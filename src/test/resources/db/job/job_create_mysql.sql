-- --------------------------------------------------------

--
-- table structure for each concrete job run
--

CREATE TABLE IF NOT EXISTS jobs
(
    job_id          bigint        NOT NULL COMMENT 'the internal unique primary index',
    user_id         bigint        NOT NULL COMMENT 'the id of the user who has requested the job by editing the scheduler the last time',
    job_type_id     smallint      NOT NULL COMMENT 'the id of the job type that should be started',
    job_status_id   smallint      NOT NULL DEFAULT 1 COMMENT 'the id of the job status at the moment',
    request_time    timestamp     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'timestamp of the request for the job execution',
    start_time      timestamp DEFAULT NULL COMMENT 'timestamp when the system has started the execution',
    end_time        timestamp DEFAULT NULL COMMENT 'timestamp when the job has been completed or canceled',
    parameter       bigint    DEFAULT NULL COMMENT 'id of the phrase with the snapped parameter set for this job start',
    change_field_id smallint  DEFAULT NULL COMMENT 'e.g. for undo jobs the id of the field that should be changed',
    row_id          text      DEFAULT NULL COMMENT 'e.g. for undo jobs the id of the row that should be changed',
    row_ids         text      DEFAULT NULL COMMENT 'the ids of the rows of a job for several rows as a json list e.g. the values of an import',
    source_id       bigint    DEFAULT NULL COMMENT 'used for import to link the source',
    ref_id          bigint    DEFAULT NULL COMMENT 'used for import to link the reference',
    priority        smallint  DEFAULT NULL COMMENT 'the base priority of the job',
    PRIMARY KEY (job_id)
)
    ENGINE = InnoDB
    DEFAULT CHARSET = utf8
    COMMENT 'for each concrete job run';

--
-- AUTO_INCREMENT for table jobs
--
ALTER TABLE jobs
    MODIFY job_id bigint NOT NULL AUTO_INCREMENT;
