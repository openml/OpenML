<?php
class MY_Api_Model extends CI_Model {
  protected $outputFormat = 'xml';
  function __construct() {
    parent::__construct();
    $this->load->helper('text');
    $this->legal_tag_entities = array('data','task','flow','setup','run');
    $this->openmlGeneralErrorCode = $this->config->item('general_http_error_code');

    $this->content_folder_modulo = 10000; // DO NOT CHANGE
    // paths
    $this->data_folders = array(
      'dataset'        => 'dataset_structured/',
      'implementation' => 'implementation/',
      'run'            => 'run_structured/',
      'misc'           => 'misc/'
    );
  }

  function xmlEscape($string) {
    return str_replace(array('&', '<', '>', '\'', '"'), array('&amp;', '&lt;', '&gt;', '&apos;', '&quot;'), $string);
  }

  // taken from: http://outlandish.com/blog/xml-to-json/
  function xmlToArray($xml, $options = array()) {
    $defaults = array(
        'namespaceSeparator' => '',//you may want this to be something other than a colon
        'attributePrefix' => '',    //to distinguish between attributes and nodes with the same name
        'alwaysArray' => array(),   //array of xml tag names which should always become arrays
        'autoArray' => true,        //only create arrays for tags which appear more than once
        'textContent' => 'value',   //key used for the text content of elements
        'autoText' => true,         //skip textContent key if node has no attributes or child nodes
        'keySearch' => false,       //optional search and replace on tag and attribute names
        'keyReplace' => false       //replace values for above search values (as passed to str_replace())
    );
    $options = array_merge($defaults, $options);
    $namespaces = $xml->getDocNamespaces();
    $namespaces[''] = null; //add base (empty) namespace
    //get attributes from all namespaces
    $attributesArray = array();
    foreach ($namespaces as $prefix => $namespace) {
        $prefix = ''; //ignore namespaces
        foreach ($xml->attributes($namespace) as $attributeName => $attribute) {
            //replace characters in attribute name
            if ($options['keySearch']) $attributeName =
                    str_replace($options['keySearch'], $options['keyReplace'], $attributeName);
            $attributeKey = $options['attributePrefix']
                    . ($prefix ? $prefix . $options['namespaceSeparator'] : '')
                    . $attributeName;
            $attributesArray[$attributeKey] = (string)$attribute;
        }
    }
    //get child nodes from all namespaces
    $tagsArray = array();
    foreach ($namespaces as $prefix => $namespace) {
        $prefix = ''; //ignore namespaces
        foreach ($xml->children($namespace) as $childXml) {
            //recurse into child nodes
            $childArray = $this->xmlToArray($childXml, $options);
            $childTagName = key($childArray);
            $childProperties = current($childArray);
            //replace characters in tag name
            if ($options['keySearch']) $childTagName =
                    str_replace($options['keySearch'], $options['keyReplace'], $childTagName);
            //add namespace prefix, if any
            if ($prefix) $childTagName = $prefix . $options['namespaceSeparator'] . $childTagName;
            if (!isset($tagsArray[$childTagName])) {
                //only entry with this key
                //test if tags of this type should always be arrays, no matter the element count
                $tagsArray[$childTagName] =
                        in_array($childTagName, $options['alwaysArray']) || !$options['autoArray']
                        ? array($childProperties) : $childProperties;
            } elseif (
                is_array($tagsArray[$childTagName]) && array_keys($tagsArray[$childTagName])
                === range(0, count($tagsArray[$childTagName]) - 1)
            ) {
                //key already exists and is integer indexed array
                $tagsArray[$childTagName][] = $childProperties;
            } else {
                //key exists so convert to integer indexed array with previous value in position 0
                $tagsArray[$childTagName] = array($tagsArray[$childTagName], $childProperties);
            }
        }
    }
    //get text content of node
    $textContentArray = array();
    $plainText = trim((string)$xml);
    if ($plainText !== '') $textContentArray[$options['textContent']] = $plainText;
    //stick it all together
    $propertiesArray = !$options['autoText'] || $attributesArray || $tagsArray || ($plainText === '')
            ? array_merge($attributesArray, $tagsArray, $textContentArray) : $plainText;
    //return node as array
    return array(
        $xml->getName() => $propertiesArray
    );
  }

  public function returnError($code, $version, $httpErrorCode = 412, $additionalInfo = null, $emailLog = false, $supress_output = false) {
    $this->Log->api_error('error', $_SERVER['REMOTE_ADDR'], $code, $_SERVER['QUERY_STRING'], $this->load->apiErrors[$code] . (($additionalInfo == null)?'':$additionalInfo) );
    $error['code'] = $code;
    $error['message'] = htmlentities( $this->load->apiErrors[$code] );
    $error['additional'] = htmlentities( $additionalInfo );
    if (!$supress_output) {
      http_response_code($httpErrorCode);
      $this->xmlContents('error-message', $version, $error);
    }
    if ($emailLog && defined('EMAIL_API_LOG')) {
      $to = EMAIL_API_LOG;
      $subject = 'OpenML API Exception: ' . $code;
      $content = 'Time: ' . now() . "\nUser: ". $this->user_id . ' (' . $this->user_email . ')' . "\nMessage: " . $error['message'] . "\nException Message: " . $emailLog;
      sendEmail($to, $subject, $content,'text');
    }
  }

  protected function xmlContents($xmlFile, $version, $source) {
    $view = 'pages/'.$this->controller.'/' . $version . '/' . $this->page.'/'.$xmlFile.'.tpl.php';
    if ($this->outputFormat == 'json') {
      $jsonTemplate = 'pages/'.$this->controller.'/' . $version . '/json/'.$xmlFile.'.tpl.php';
      if (file_exists(APPPATH . 'views/' . $jsonTemplate)) { // if we have native json templates
        $json = $this->load->view($jsonTemplate, $source, true);
        header('Content-length: ' . strlen($json) );
        header('Content-type: application/json; charset=utf-8');
        echo $json;
      } else { // use xml template and convert to json
        $data = $this->load->view($view, $source, true);
        $xml = simplexml_load_string($data);
        $json = json_encode($this->xmlToArray($xml));
        header('Content-length: ' . strlen($json));
        header('Content-type: application/json; charset=utf-8');
        echo $json;
      }
    } else { // output format = xml, use plain xml templates
      $data = $this->load->view($view, $source, true);
      header('Content-length: ' . strlen($data) );
      header('Content-type: text/xml; charset=utf-8');
      echo $data;
    }
  }

  protected function parse_filters($segs, $legal_filters) {
    // function used in listing functions. Obtains a list of uri segments (e.g., limit/50/offset/100),
    // and turns these into a key value dict. Also identifies illegal filters
    $filter_values = array();
    $illegal_filters = array();
    for ($i = 0; $i < count($segs); $i += 2) {
      $filter_name = $segs[$i];
      if (in_array($segs[$i], $legal_filters) == false) {
        $illegal_filters[] = $filter_name;
      } else {
        if (count($segs) > $i + 1) {
          $filter_values[$filter_name] = urldecode($segs[$i+1]);
        }
      }
    }
    return array($filter_values, $illegal_filters);
  }

  protected function check_filter_inputs($filter_value, $legal_filters, $allowed_string_values) {
    // checks for the listing functions the filter inputs.
    // filter_value is a dict mapping from filter name to value; legal_filters is a list of all filters;
    // for all filters it is assumed that the values should be a natural number. allowed_string_values
    // is a list of filter names where a (safe) string value is allowed.
    // checks the input of each filter on the constraints. Returns a list of filters with illegal values

    $illegal_fields = array();
    for($i = 0; $i < count($legal_filters); ++$i) {
      $filter_name = $legal_filters[$i];
      $value = element($filter_name, $filter_value, null);

      if (strpos($filter_name, 'number_') === 0) {
        if ($value !== null && !preg_match('/^\d+(\.\d+)?(\.\.\d+(\.\d+)?)?$/D', $value)) {
        $illegal_fields[] = $filter_name;
        }
      } elseif (in_array($filter_name, $allowed_string_values)) {
        if(!is_safe($value)) {
          $illegal_fields[] = $filter_name;
        }
      } else {
        if ($value !== null) {
          if (strlen($value) == 0 || !is_cs_natural_numbers($value)) {
            $illegal_fields[] = $filter_name;
          }
        }
      }
    }
    return $illegal_fields;
  }

  /* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
   * @function entity_tag_untag:
   *    tags or untags an entity (data, flow, task, setup, run)
   *
   * @param type (string):
   *    in {dataset, implementation, run, task, algorithm_setup} (pointing
   *    to a database table)
   * @param entity_id (int):
   *    the id in the table mentioned by type
   * @param tag (str):
   *    the name of the tag
   * @param do_untag (bool):
   *    tags iff false, untags iff false
   * @param special_name (str):
   *    used by ES and the xml tag. (data, flow, task, setup, run)
   *
   * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * */
  protected function entity_tag_untag($type, $id, $tag, $do_untag, $special_name, $supress_output = false) {
    // legacy: special name should be same as type for version 2
    // checks if type in {dataset, implementation, run, task, algorithm_setup}
    $taggable = $this->config->item('taggable_entities');
    if(!in_array($type, array_keys($taggable))) {
      $this->returnError(470, $this->version);
      return false;
    }
    $id = (int)$id;
    if ( $id <= 0 || $tag == false) {
      $this->returnError(471, $this->version);
      return false;
    }

    if (strlen($tag) > 64 || !is_system_string($tag)) {
      $this->returnError(477, $this->version);
      return false;
    }

    $model_name_entity = ucfirst($type);
    $model_name_tag = ucfirst($taggable[$type]);
    $currentTime = now();

    // 2026-12: Legacy studies used to manipulate their related content through special tags.
    // Legacy studies are being phased out and we no longer allow them to be created
    // or modified. In other words, we do not want users to use their special tags anymore.
    // Because we no longer allow the creation of legacy studies, the list of legacy tags can
    // no longer change. To avoid an extra roundtrip to the database, we can now include the 
    // final list of prohibited tags here directly (see also #1338):
    $legacy_tags = array(
      "study_1",
      "study_2",
      "study_3",
      "study_5",
      "study_7",
      "study_8",
      "study_10",
      "study_11",
      "study_12",
      "study_13",
      "study_17",
      "study_20",
      "study_22",
      "study_24",
      "study_25",
      "study_27",
      "study_30",
      "study_31",
      "study_16",
      "study_32",
      "study_34",
      "study_37",
      "study_38",
      "study_41",
      "study_50",
      "study_51",
      "study_52",
      "study_53",
      "study_55",
      "study_58",
      "study_61",
      "study_63",
      "study_65",
      "study_68",
      "study_69",
      "study_70",
      "study_71",
      "study_72",
      "study_73",
      "study_75",
      "study_76",
      "study_77",
      "study_78",
      "study_79",
      "study_81",
      "study_88",
      "study_90",
      "study_91",
      "study_93",
      "study_94",
      "study_95",
      "study_97",
      "study_98",
      "study_103",
      "study_107",
      "study_108",
      "study_109",
      "study_110",
      "study_118",
      "study_119",
      "study_120",
      "study_127",
      "study_130",
      "study_131",
      "study_132",
      "study_133",
      "study_134",
      "study_137",
      "study_140",
      "study_142",
      "study_143",
      "study_144",
      "study_146",
      "study_151",
      "study_152",
      "study_153",
      "study_156",
      "study_159",
      "study_161",
      "study_162",
      "study_163",
      "study_164",
      "study_167",
      "study_171",
      "study_184",
      "study_188",
      "study_189",
      "study_190",
      "study_192",
      "study_193",
      "study_194",
      "study_195",
      "study_197",
      "study_201",
      "study_205",
      "study_206",
      "study_207",
    );
    
    if (in_array($tag, $legacy_tags)) {
      $this->returnError(478, $this->version);
      return false;
    }

    $entity = $this->{$model_name_entity}->getById($id);
    if (!$entity) {
      $this->returnError(472, $this->version);
      return false;
    }

    if ($do_untag) {
      /* * * * * * * * * * *
       *     U N T A G     *
       * * * * * * * * * * */
      $tag_record = $this->{$model_name_tag}->getWhereSingle('id = ' . $id . ' AND tag = "' . $tag . '"');
      if ($tag_record == false) {
        $this->returnError(475, $this->version);
        return false;
      }
      if ($type == "dataset" || $type == "implementation" || $type == "run") {
        $owner = $entity->uploader;
      } else {
        # Setups don't have either an owner or a creator, so this resolves to null,
        # and access is only granted to the tag uploader or admins, as intended.
        $owner = $entity->creator;
      }
      $is_admin = $this->ion_auth->is_admin($this->user_id);
      if ($owner != $this->user_id && $tag_record->uploader != $this->user_id && $is_admin == false) {
        $this->returnError(476, $this->version);
        return false;
      }
      $this->{$model_name_tag}->delete( array( $id, $tag ) );
    } else {
      /* * * * * * * * * * *
       *       T A G       *
       * * * * * * * * * * */
      $tags = $this->{$model_name_tag}->getColumnWhere('tag', 'id = ' . $id);
      if($tags != false && in_array($tag, $tags)) {
        $this->returnError(473, $this->version, 450, 'id=' . $id . '; tag=' . $tag);
        return false;
      }
      if(strlen($tag) > 64 || !is_system_string($tag)){
        $this->returnError(477, $this->version, 450, 'id=' . $id . '; tag=' . $tag);
        return false;
      }
      
      $tag_data = array(
        'id' => $id,
        'tag' => $tag,
        'uploader' => $this->user_id,
        'date' => $currentTime
      );
      $res = $this->{$model_name_tag}->insert($tag_data);
      if ($res == false) {
        $this->returnError(474, $this->version);
        return false;
      }
    }
    try {
      //update index
      if ($special_name != 'setup') { // setups can not be indexed
        $this->elasticsearch->update_tags($special_name, $id);
      }
    } catch (Exception $e) {
      $this->returnError(105, $this->version, $this->openmlGeneralErrorCode, $e->getMessage(), false, $supress_output);
      return false;
    }
    if (!$supress_output) {
      $tags = $this->{$model_name_tag}->getColumnWhere('tag', 'id = ' . $id);
      $this->xmlContents(
        'entity-tag',
        $this->version,
        array(
          'id' => $id,
          'xml_tag_name' => $special_name . '_' . ($do_untag ? 'untag' : 'tag'),
          'tags' => $tags)
      );
    }
    return true;
  }

  protected function list_tags($type, $special_name) {
    // legacy: special name should be same as type for version 2
    $taggable = $this->config->item('taggable_entities');
    if (!in_array($type, array_keys($taggable))) {
      $this->returnError(1001, $this->version);
      return;
    }
    $model_name_tag = ucfirst($taggable[$type]);
    $tags = $this->{$model_name_tag}->getDistinct('tag');
    if ($tags === false) {
      $this->returnError(1002, $this->version);
      return;
    }
    $this->xmlContents(
      'entity-tag-list',
      $this->version,
      array(
        'xml_tag_name' => $special_name,
        'tags' => $tags)
    );
  }
}
?>
