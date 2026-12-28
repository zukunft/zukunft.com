-- --------------------------------------------------------

--
-- table structure to link view to a word, triple, verb or formula with an n:m relation
--

CREATE TABLE IF NOT EXISTS term_views
(
    term_view_id      bigint       NOT NULL COMMENT 'the internal unique primary index',
    term_id           bigint       NOT NULL,
    view_id           bigint       NOT NULL,
    view_link_type_id smallint     NOT NULL DEFAULT 1 COMMENT '1 = from_term_id is link the terms table; 2=link to the term_links table;3=to term_groups',
    user_id           bigint   DEFAULT NULL COMMENT 'the owner / creator of the term_view',
    order_nbr         bigint   DEFAULT NULL COMMENT 'to set the priority of the views linked to one term',
    view_style_id     smallint DEFAULT NULL COMMENT 'the display style of the view if it is shown for this term',
    description       text     DEFAULT NULL,
    excluded          smallint DEFAULT NULL COMMENT 'true if a user, but not all, have removed it',
    share_type_id     smallint DEFAULT NULL COMMENT 'to restrict the access',
    protect_id        smallint DEFAULT NULL COMMENT 'to protect against unwanted changes',
    PRIMARY KEY (term_view_id)
)
    ENGINE = InnoDB
    DEFAULT CHARSET = utf8
    COMMENT 'to link view to a word, triple, verb or formula with an n:m relation';

--
-- AUTO_INCREMENT for table term_views
--
ALTER TABLE term_views
    MODIFY term_view_id bigint NOT NULL AUTO_INCREMENT;

--
-- table structure to save user-specific changes to link view to a word, triple, verb or formula with an n:m relation
--

CREATE TABLE IF NOT EXISTS user_term_views
(
    term_view_id      bigint       NOT NULL COMMENT 'with the user_id the internal unique primary index',
    user_id           bigint       NOT NULL COMMENT 'the changer of the term_view',
    language_id       smallint     NOT NULL DEFAULT 1 COMMENT 'the language of the texts of the row: the default language for the changes of the user and any other language for a translation',
    view_link_type_id smallint DEFAULT NULL,
    order_nbr         bigint   DEFAULT NULL COMMENT 'to set the priority of the views linked to one term',
    view_style_id     smallint DEFAULT NULL COMMENT 'the display style of the view if it is shown for this term',
    description       text     DEFAULT NULL,
    excluded          smallint DEFAULT NULL COMMENT 'true if a user, but not all, have removed it',
    share_type_id     smallint DEFAULT NULL COMMENT 'to restrict the access',
    protect_id        smallint DEFAULT NULL COMMENT 'to protect against unwanted changes',
    PRIMARY KEY (term_view_id, user_id, language_id)
)
    ENGINE = InnoDB
    DEFAULT CHARSET = utf8
    COMMENT 'to link view to a word, triple, verb or formula with an n:m relation';
