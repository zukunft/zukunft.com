-- --------------------------------------------------------

--
-- indexes for table sources
--

ALTER TABLE sources
    ADD KEY sources_user_idx (user_id),
    ADD KEY sources_source_name_idx (source_name),
    ADD KEY sources_source_type_idx (source_type_id),
    ADD KEY sources_view_idx (view_id);

--
-- indexes for table user_sources
--

ALTER TABLE user_sources
    ADD KEY user_sources_source_idx (source_id),
    ADD KEY user_sources_user_idx (user_id),
    ADD KEY user_sources_language_idx (language_id),
    ADD KEY user_sources_source_name_idx (source_name),
    ADD KEY user_sources_source_type_idx (source_type_id),
    ADD KEY user_sources_view_idx (view_id);
