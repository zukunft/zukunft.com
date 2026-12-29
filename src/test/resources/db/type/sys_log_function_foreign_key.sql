--
-- constraints for table sys_log_functions
--

ALTER TABLE sys_log_functions
    ADD CONSTRAINT sys_log_functions_sys_log_function_name_uk UNIQUE (sys_log_function_name),
    ADD CONSTRAINT sys_log_functions_code_id_uk UNIQUE (code_id);
