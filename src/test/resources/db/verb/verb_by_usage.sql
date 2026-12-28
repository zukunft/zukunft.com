PREPARE verb_by_usage (bigint) AS
    SELECT     triple_id
          FROM triples
         WHERE verb_id = $1;