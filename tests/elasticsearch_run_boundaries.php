<?php
// Run from the repository root: php tests/elasticsearch_run_boundaries.php
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/openml_OS/libraries/ElasticSearch.php';

class RunBoundaryFixtureDatabase {
    private $runIds;

    public function __construct($runIds) {
        $this->runIds = $runIds;
    }

    public function query($sql) {
        if (strpos($sql, 'SELECT max(rid)') === 0) {
            return array((object) array('maxrun' => $this->runIds ? max($this->runIds) : null));
        }
        if (strpos($sql, 'SELECT count(rid)') === 0) {
            return array((object) array('runcount' => count($this->runIds)));
        }
        if (strpos($sql, 'FROM run r,run_evaluated ') !== false) {
            if (!preg_match('/rid>=(\d+) and rid<(\d+)/', $sql, $range)) {
                throw new RuntimeException('Missing run range: ' . $sql);
            }
            $rows = array();
            foreach ($this->runIds as $id) {
                if ($id >= $range[1] && $id < $range[2]) {
                    $rows[] = (object) array('rid' => $id, 'uploader' => 1, 'setup' => 1,
                        'implementation_id' => 1, 'task_id' => 1, 'start_time' => '2026-01-01');
                }
            }
            return $rows;
        }
        if (strpos($sql, 'FROM task_inputs ') !== false) {
            return array((object) array('task_id' => 1, 'embargo_end_date' => '2000-01-01',
                'ttname' => 'Supervised Regression', 'did' => 1,
                'dname' => 'fixture', 'epname' => 'fixture'));
        }
        foreach (array('FROM input_setting ', 'FROM data_feature ', 'from runfile ',
                       'FROM evaluation_fold ', 'FROM evaluation ', 'from run_study ') as $table) {
            if (strpos($sql, $table) !== false) {
                return false;
            }
        }
        throw new RuntimeException('Unexpected query: ' . $sql);
    }
}

class RunBoundaryFixtureClient {
    public $documents = array();

    public function bulk($params) {
        $items = array();
        for ($i = 0; $i < count($params['body']); $i += 2) {
            $id = $params['body'][$i]['index']['_id'];
            $document = $params['body'][$i + 1];
            if ($document['run_id'] !== $id) {
                throw new RuntimeException('Run document does not match its index ID.');
            }
            $this->documents[$id] = $document;
            $items[] = array();
        }
        return array('items' => $items);
    }
}

class RunBoundaryFixtureIndexer extends ElasticSearch {
    public $db;
    public $client;
    public $CI;
    public $flow_names = array(1 => 'fixture');
    public $user_names = array(1 => 'fixture');

    public function __construct($runIds) {
        $this->db = new RunBoundaryFixtureDatabase($runIds);
        $this->client = new RunBoundaryFixtureClient();
        $tags = new class {
            public function getAssociativeArray($key, $value, $where) {
                return false;
            }
        };
        $this->CI = (object) array('Run_tag' => $tags);
    }
}

$cases = array(
    'empty database' => array(array(), 0, array()),
    'single run at starting ID' => array(array(1), 1, array(1)),
    'maximum at default-start batch boundary' => array(array(1, 99, 100), 0, array(1, 99, 100)),
    'maximum at resumed batch boundary' => array(array(1, 100, 101), 1, array(1, 100, 101)),
    'maximum at later batch boundary' => array(array(1, 100, 101, 200, 201), 1, array(1, 100, 101, 200, 201)),
    'maximum inside final batch' => array(array(1, 99), 0, array(1, 99)),
    'start beyond maximum' => array(array(1, 101), 102, array()),
    'custom start excludes earlier runs' => array(array(1, 51, 150, 151), 51, array(51, 150, 151))
);

$method = new ReflectionMethod(ElasticSearch::class, 'index_run');
if (PHP_VERSION_ID < 80100) {
    $method->setAccessible(true);
}

$failures = 0;
foreach ($cases as $name => $case) {
    list($runIds, $startId, $expected) = $case;
    $indexer = new RunBoundaryFixtureIndexer($runIds);
    $method->invoke($indexer, false, $startId, false, 0);
    $actual = array_keys($indexer->client->documents);
    sort($actual);
    if ($actual !== $expected) {
        $failures++;
        fwrite(STDERR, 'FAIL: ' . $name . PHP_EOL
            . 'Expected run IDs: ' . json_encode($expected) . PHP_EOL
            . 'Actual run IDs: ' . json_encode($actual) . PHP_EOL);
    } else {
        echo 'PASS: ' . $name . PHP_EOL;
    }
}

echo (count($cases) - $failures) . '/' . count($cases) . ' cases passed.' . PHP_EOL;
exit($failures === 0 ? 0 : 1);
