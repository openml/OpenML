# Regression tests

Run the evaluation indexing regression checks from the repository root:

```sh
php tests/elasticsearch_evaluations.php
```

The script calls the actual evaluation-fetching method with fixture database rows.
It requires PHP but no running database, Elasticsearch server, or Composer dependencies.
It exits with a nonzero status when a case fails.
