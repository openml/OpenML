<?php
// Run from the repository root: php tests/elasticsearch_evaluations.php
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/openml_OS/libraries/ElasticSearch.php';

class EvaluationFixtureDatabase {
    private $value;
    private $stdev;
    private $folds;

    public function __construct($value, $stdev, $folds) {
        $this->value = $value;
        $this->stdev = $stdev;
        $this->folds = $folds;
    }

    public function query($sql) {
        if (strpos($sql, 'FROM evaluation_fold ') !== false) {
            $rows = array();
            foreach ($this->folds as $fold => $value) {
                $rows[] = (object) array('source' => 1, 'function' => 'mean_absolute_error',
                    'repeat' => 0, 'fold' => $fold, 'value' => $value);
            }
            return $rows;
        }
        if (strpos($sql, 'FROM evaluation ') !== false) {
            return array((object) array('source' => 1, 'function' => 'mean_absolute_error',
                'value' => $this->value, 'stdev' => $this->stdev, 'array_data' => null));
        }
        throw new RuntimeException('Unexpected query: ' . $sql);
    }
}

$cases = array(
    'integer zero values' => array(0, 0, array(0),
        array('value' => 0.0, 'stdev' => 0.0, 'per_fold' => array(array(0.0)))),
    'string zero values from MySQL' => array('0', '0', array('0'),
        array('value' => 0.0, 'stdev' => 0.0, 'per_fold' => array(array(0.0)))),
    'zero standard deviation with nonzero value' => array(0.5, 0, array(),
        array('value' => 0.5, 'stdev' => 0.0)),
    'mixed folds preserve zeroes and omit nulls' => array(0.25, null, array(0, 0.5, null, '0'),
        array('value' => 0.25, 'per_fold' => array(array(0.0, 0.5, 0.0)))),
    'nonzero values retain rounding' => array('0.123456', '0.012345', array(-0.123456, 0.987654),
        array('value' => 0.1235, 'stdev' => 0.0123, 'per_fold' => array(array(-0.1235, 0.9877)))),
    'null aggregate fields remain omitted' => array(null, null, array(), array())
);

$method = new ReflectionMethod(ElasticSearch::class, 'fetch_evaluations');
if (PHP_VERSION_ID < 80100) {
    $method->setAccessible(true);
}

$failures = 0;
foreach ($cases as $name => $case) {
    list($value, $stdev, $folds, $fields) = $case;
    $database = new EvaluationFixtureDatabase($value, $stdev, $folds);
    $indexer = new class($database) extends ElasticSearch {
        public $db;

        public function __construct($database) {
            $this->db = $database;
        }
    };
    $expected = array(1 => array(array_merge(
        array('evaluation_measure' => 'mean_absolute_error'), $fields)));
    $actual = $method->invoke($indexer, 1, 2);
    if ($actual !== $expected) {
        $failures++;
        fwrite(STDERR, 'FAIL: ' . $name . PHP_EOL
            . 'Expected: ' . var_export($expected, true) . PHP_EOL
            . 'Actual: ' . var_export($actual, true) . PHP_EOL);
    } else {
        echo 'PASS: ' . $name . PHP_EOL;
    }
}

echo (count($cases) - $failures) . '/' . count($cases) . ' cases passed.' . PHP_EOL;
exit($failures === 0 ? 0 : 1);
