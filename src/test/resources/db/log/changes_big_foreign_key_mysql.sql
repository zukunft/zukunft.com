-- --------------------------------------------------------

--
-- constraints for table changes_big
--

ALTER TABLE changes_big
    ADD CONSTRAINT changes_big_user_fk FOREIGN KEY (user_id) REFERENCES users (user_id),
    ADD CONSTRAINT changes_big_change_action_fk FOREIGN KEY (change_action_id) REFERENCES change_actions (change_action_id),
    ADD CONSTRAINT changes_big_change_field_fk FOREIGN KEY (change_field_id) REFERENCES change_fields (change_field_id),
    ADD CONSTRAINT changes_big_language_fk FOREIGN KEY (language_id) REFERENCES languages (language_id);
