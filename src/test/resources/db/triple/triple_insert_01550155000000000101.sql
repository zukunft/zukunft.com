PREPARE triple_insert_01550155000000000101 (bigint, bigint, bigint, text, smallint, smallint, smallint, smallint) AS
    INSERT INTO triples (user_id, from_phrase_id, to_phrase_id, description, phrase_type_id, verb_id, excluded, protect_id)
         VALUES         ($1, $2, $3, $4, $5, $6, $7, $8)
      RETURNING triple_id;