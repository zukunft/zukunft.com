-- --------------------------------------------------------

--
-- table structure to link view to a word, triple, verb or formula with an n:m relation
--

CREATE TABLE IF NOT EXISTS term_views
(
    term_view_id      BIGSERIAL PRIMARY KEY,
    term_id           bigint        NOT NULL,
    view_id           bigint        NOT NULL,
    view_link_type_id smallint      NOT NULL DEFAULT 1,
    user_id           bigint    DEFAULT NULL,
    order_nbr         bigint    DEFAULT NULL,
    view_style_id     smallint  DEFAULT NULL,
    description       text      DEFAULT NULL,
    excluded          smallint  DEFAULT NULL,
    share_type_id     smallint  DEFAULT NULL,
    protect_id        smallint  DEFAULT NULL
);

COMMENT ON TABLE term_views                    IS 'to link view to a word, triple, verb or formula with an n:m relation';
COMMENT ON COLUMN term_views.term_view_id      IS 'the internal unique primary index';
COMMENT ON COLUMN term_views.view_link_type_id IS '1 = from_term_id is link the terms table; 2=link to the term_links table;3=to term_groups';
COMMENT ON COLUMN term_views.user_id           IS 'the owner / creator of the term_view';
COMMENT ON COLUMN term_views.order_nbr         IS 'to set the priority of the views linked to one term';
COMMENT ON COLUMN term_views.view_style_id     IS 'the display style of the view if it is shown for this term';
COMMENT ON COLUMN term_views.excluded          IS 'true if a user, but not all, have removed it';
COMMENT ON COLUMN term_views.share_type_id     IS 'to restrict the access';
COMMENT ON COLUMN term_views.protect_id        IS 'to protect against unwanted changes';

--
-- table structure to save user-specific changes to link view to a word, triple, verb or formula with an n:m relation
--

CREATE TABLE IF NOT EXISTS user_term_views
(
    term_view_id      bigint       NOT NULL,
    user_id           bigint       NOT NULL,
    language_id       smallint     NOT NULL DEFAULT 1,
    view_link_type_id smallint DEFAULT NULL,
    order_nbr         bigint   DEFAULT NULL,
    view_style_id     smallint DEFAULT NULL,
    description       text     DEFAULT NULL,
    excluded          smallint DEFAULT NULL,
    share_type_id     smallint DEFAULT NULL,
    protect_id        smallint DEFAULT NULL
);

COMMENT ON TABLE user_term_views                IS 'to link view to a word, triple, verb or formula with an n:m relation';
COMMENT ON COLUMN user_term_views.term_view_id  IS 'with the user_id the internal unique primary index';
COMMENT ON COLUMN user_term_views.user_id       IS 'the changer of the term_view';
COMMENT ON COLUMN user_term_views.language_id   IS 'the language of the texts of the row: the default language for the changes of the user and any other language for a translation';
COMMENT ON COLUMN user_term_views.order_nbr     IS 'to set the priority of the views linked to one term';
COMMENT ON COLUMN user_term_views.view_style_id IS 'the display style of the view if it is shown for this term';
COMMENT ON COLUMN user_term_views.excluded      IS 'true if a user, but not all, have removed it';
COMMENT ON COLUMN user_term_views.share_type_id IS 'to restrict the access';
COMMENT ON COLUMN user_term_views.protect_id    IS 'to protect against unwanted changes';
