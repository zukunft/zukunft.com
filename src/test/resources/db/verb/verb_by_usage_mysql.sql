PREPARE verb_by_usage FROM
   'SELECT     triple_id
          FROM triples
         WHERE verb_id = ?';