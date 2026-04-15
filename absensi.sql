--
-- PostgreSQL database dump
--

\restrict GcJcb36AYneeeefnBsjD4i0XPsXQN8DKrHU8TKC7u9ZxdQiw5b9vCz6YIi9OUBi

-- Dumped from database version 18.1
-- Dumped by pg_dump version 18.1

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: attendances; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.attendances (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    date date NOT NULL,
    check_in timestamp(0) without time zone,
    check_out timestamp(0) without time zone,
    latitude numeric(10,7),
    longitude numeric(10,7),
    method character varying(255),
    status character varying(255),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT attendances_method_check CHECK (((method)::text = ANY ((ARRAY['fingerprint'::character varying, 'mobile'::character varying])::text[]))),
    CONSTRAINT attendances_status_check CHECK (((status)::text = ANY ((ARRAY['present'::character varying, 'late'::character varying, 'absent'::character varying])::text[])))
);


ALTER TABLE public.attendances OWNER TO postgres;

--
-- Name: attendances_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.attendances_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.attendances_id_seq OWNER TO postgres;

--
-- Name: attendances_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.attendances_id_seq OWNED BY public.attendances.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: employee_children_birth_certificates; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_children_birth_certificates (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    child_name character varying(255) NOT NULL,
    birth_date date,
    certificate_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    relationship character varying(50)
);


ALTER TABLE public.employee_children_birth_certificates OWNER TO postgres;

--
-- Name: employee_children_birth_certificates_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_children_birth_certificates_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_children_birth_certificates_id_seq OWNER TO postgres;

--
-- Name: employee_children_birth_certificates_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_children_birth_certificates_id_seq OWNED BY public.employee_children_birth_certificates.id;


--
-- Name: employee_education_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_education_histories (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    level character varying(10) NOT NULL,
    institution_name character varying(255) NOT NULL,
    major character varying(255),
    year_start integer,
    year_end integer,
    gpa numeric(4,2),
    is_last boolean DEFAULT false NOT NULL,
    certificate_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_education_histories OWNER TO postgres;

--
-- Name: employee_education_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_education_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_education_histories_id_seq OWNER TO postgres;

--
-- Name: employee_education_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_education_histories_id_seq OWNED BY public.employee_education_histories.id;


--
-- Name: employee_job_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_job_histories (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    "position" character varying(255) NOT NULL,
    work_unit character varying(255),
    start_date date,
    end_date date,
    decree_number character varying(255),
    decree_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_job_histories OWNER TO postgres;

--
-- Name: employee_job_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_job_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_job_histories_id_seq OWNER TO postgres;

--
-- Name: employee_job_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_job_histories_id_seq OWNED BY public.employee_job_histories.id;


--
-- Name: employee_placement_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_placement_histories (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    work_unit character varying(255) NOT NULL,
    "position" character varying(255),
    start_date date,
    end_date date,
    notes text,
    decree_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_placement_histories OWNER TO postgres;

--
-- Name: employee_placement_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_placement_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_placement_histories_id_seq OWNER TO postgres;

--
-- Name: employee_placement_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_placement_histories_id_seq OWNED BY public.employee_placement_histories.id;


--
-- Name: employee_rank_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_rank_histories (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    rank character varying(255),
    grade character varying(10),
    effective_date date,
    decree_number character varying(255),
    decree_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_rank_histories OWNER TO postgres;

--
-- Name: employee_rank_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_rank_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_rank_histories_id_seq OWNER TO postgres;

--
-- Name: employee_rank_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_rank_histories_id_seq OWNED BY public.employee_rank_histories.id;


--
-- Name: employee_schedules; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_schedules (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    date date NOT NULL,
    shift_id bigint,
    is_wfh boolean DEFAULT false NOT NULL,
    status character varying(255) DEFAULT 'workday'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT employee_schedules_status_check CHECK (((status)::text = ANY ((ARRAY['workday'::character varying, 'off'::character varying])::text[])))
);


ALTER TABLE public.employee_schedules OWNER TO postgres;

--
-- Name: employee_schedules_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_schedules_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_schedules_id_seq OWNER TO postgres;

--
-- Name: employee_schedules_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_schedules_id_seq OWNED BY public.employee_schedules.id;


--
-- Name: employee_training_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_training_histories (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    training_name character varying(255) NOT NULL,
    organizer character varying(255),
    start_date date,
    end_date date,
    certificate_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_training_histories OWNER TO postgres;

--
-- Name: employee_training_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_training_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_training_histories_id_seq OWNER TO postgres;

--
-- Name: employee_training_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_training_histories_id_seq OWNED BY public.employee_training_histories.id;


--
-- Name: employee_types; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_types (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_types OWNER TO postgres;

--
-- Name: employee_types_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_types_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_types_id_seq OWNER TO postgres;

--
-- Name: employee_types_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_types_id_seq OWNED BY public.employee_types.id;


--
-- Name: employee_violation_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employee_violation_histories (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    violation_type character varying(255) NOT NULL,
    date date,
    sanction character varying(255),
    notes text,
    evidence_path character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employee_violation_histories OWNER TO postgres;

--
-- Name: employee_violation_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employee_violation_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employee_violation_histories_id_seq OWNER TO postgres;

--
-- Name: employee_violation_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employee_violation_histories_id_seq OWNED BY public.employee_violation_histories.id;


--
-- Name: employees; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.employees (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    nip character varying(255),
    nik character varying(255) NOT NULL,
    employee_type_id bigint NOT NULL,
    "position" character varying(255),
    work_unit character varying(255),
    phone character varying(255),
    email character varying(255),
    address text,
    status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    join_date date,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    base_allowance numeric(14,2),
    place_of_birth character varying(255),
    date_of_birth date,
    gender character varying(20),
    religion character varying(50),
    marital_status character varying(50),
    blood_type character varying(5),
    photo_path character varying(255),
    ktp_path character varying(255),
    kk_path character varying(255),
    npwp_path character varying(255),
    bpjs_path character varying(255),
    last_education character varying(255),
    current_education character varying(255),
    schedule_template_id bigint,
    CONSTRAINT employees_status_check CHECK (((status)::text = ANY ((ARRAY['active'::character varying, 'inactive'::character varying])::text[])))
);


ALTER TABLE public.employees OWNER TO postgres;

--
-- Name: employees_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.employees_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.employees_id_seq OWNER TO postgres;

--
-- Name: employees_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.employees_id_seq OWNED BY public.employees.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: fingerprint_logs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.fingerprint_logs (
    id bigint NOT NULL,
    employee_id bigint,
    datetime timestamp(0) without time zone NOT NULL,
    device_id character varying(255),
    raw_data text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    event_type smallint
);


ALTER TABLE public.fingerprint_logs OWNER TO postgres;

--
-- Name: fingerprint_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.fingerprint_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.fingerprint_logs_id_seq OWNER TO postgres;

--
-- Name: fingerprint_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.fingerprint_logs_id_seq OWNED BY public.fingerprint_logs.id;


--
-- Name: holidays; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.holidays (
    id bigint NOT NULL,
    date date NOT NULL,
    description character varying(255) NOT NULL,
    type character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT holidays_type_check CHECK (((type)::text = ANY ((ARRAY['national'::character varying, 'collective_leave'::character varying, 'local'::character varying])::text[])))
);


ALTER TABLE public.holidays OWNER TO postgres;

--
-- Name: holidays_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.holidays_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.holidays_id_seq OWNER TO postgres;

--
-- Name: holidays_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.holidays_id_seq OWNED BY public.holidays.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO postgres;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: leave_requests; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.leave_requests (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    date date NOT NULL,
    leave_type_id bigint NOT NULL,
    description text,
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT leave_requests_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


ALTER TABLE public.leave_requests OWNER TO postgres;

--
-- Name: leave_requests_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.leave_requests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.leave_requests_id_seq OWNER TO postgres;

--
-- Name: leave_requests_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.leave_requests_id_seq OWNED BY public.leave_requests.id;


--
-- Name: leave_types; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.leave_types (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.leave_types OWNER TO postgres;

--
-- Name: leave_types_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.leave_types_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.leave_types_id_seq OWNER TO postgres;

--
-- Name: leave_types_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.leave_types_id_seq OWNED BY public.leave_types.id;


--
-- Name: location_logs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.location_logs (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    datetime timestamp(0) without time zone NOT NULL,
    latitude numeric(10,7) NOT NULL,
    longitude numeric(10,7) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.location_logs OWNER TO postgres;

--
-- Name: location_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.location_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.location_logs_id_seq OWNER TO postgres;

--
-- Name: location_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.location_logs_id_seq OWNED BY public.location_logs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- Name: performance_logs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.performance_logs (
    id bigint NOT NULL,
    employee_id bigint NOT NULL,
    month smallint NOT NULL,
    year smallint NOT NULL,
    total_late integer DEFAULT 0 NOT NULL,
    total_absent integer DEFAULT 0 NOT NULL,
    deduction numeric(12,2) DEFAULT '0'::numeric NOT NULL,
    overtime integer DEFAULT 0 NOT NULL,
    total_allowance numeric(12,2) DEFAULT '0'::numeric NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    late_count integer DEFAULT 0 NOT NULL,
    early_leave_count integer DEFAULT 0 NOT NULL,
    missing_attendance_count integer DEFAULT 0 NOT NULL,
    alpa_count integer DEFAULT 0 NOT NULL
);


ALTER TABLE public.performance_logs OWNER TO postgres;

--
-- Name: performance_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.performance_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.performance_logs_id_seq OWNER TO postgres;

--
-- Name: performance_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.performance_logs_id_seq OWNED BY public.performance_logs.id;


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name text NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personal_access_tokens OWNER TO postgres;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.personal_access_tokens_id_seq OWNER TO postgres;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: schedule_template_details; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.schedule_template_details (
    id bigint NOT NULL,
    template_id bigint NOT NULL,
    day_of_week character varying(255) NOT NULL,
    shift_id bigint,
    is_wfh boolean DEFAULT false NOT NULL,
    is_off boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.schedule_template_details OWNER TO postgres;

--
-- Name: schedule_template_details_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.schedule_template_details_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.schedule_template_details_id_seq OWNER TO postgres;

--
-- Name: schedule_template_details_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.schedule_template_details_id_seq OWNED BY public.schedule_template_details.id;


--
-- Name: schedule_templates; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.schedule_templates (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    type character varying(255) NOT NULL,
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT schedule_templates_type_check CHECK (((type)::text = ANY ((ARRAY['ASN'::character varying, 'NON ASN'::character varying])::text[])))
);


ALTER TABLE public.schedule_templates OWNER TO postgres;

--
-- Name: schedule_templates_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.schedule_templates_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.schedule_templates_id_seq OWNER TO postgres;

--
-- Name: schedule_templates_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.schedule_templates_id_seq OWNED BY public.schedule_templates.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- Name: settings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.settings (
    id bigint NOT NULL,
    key character varying(255) NOT NULL,
    value text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.settings OWNER TO postgres;

--
-- Name: settings_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.settings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.settings_id_seq OWNER TO postgres;

--
-- Name: settings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.settings_id_seq OWNED BY public.settings.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: work_shifts; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.work_shifts (
    id bigint NOT NULL,
    shift_name character varying(255) NOT NULL,
    check_in_time time(0) without time zone NOT NULL,
    check_out_time time(0) without time zone NOT NULL,
    late_tolerance_minutes integer DEFAULT 0 NOT NULL,
    overtime_start_time time(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.work_shifts OWNER TO postgres;

--
-- Name: work_shifts_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.work_shifts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.work_shifts_id_seq OWNER TO postgres;

--
-- Name: work_shifts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.work_shifts_id_seq OWNED BY public.work_shifts.id;


--
-- Name: attendances id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.attendances ALTER COLUMN id SET DEFAULT nextval('public.attendances_id_seq'::regclass);


--
-- Name: employee_children_birth_certificates id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_children_birth_certificates ALTER COLUMN id SET DEFAULT nextval('public.employee_children_birth_certificates_id_seq'::regclass);


--
-- Name: employee_education_histories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_education_histories ALTER COLUMN id SET DEFAULT nextval('public.employee_education_histories_id_seq'::regclass);


--
-- Name: employee_job_histories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_job_histories ALTER COLUMN id SET DEFAULT nextval('public.employee_job_histories_id_seq'::regclass);


--
-- Name: employee_placement_histories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_placement_histories ALTER COLUMN id SET DEFAULT nextval('public.employee_placement_histories_id_seq'::regclass);


--
-- Name: employee_rank_histories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_rank_histories ALTER COLUMN id SET DEFAULT nextval('public.employee_rank_histories_id_seq'::regclass);


--
-- Name: employee_schedules id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_schedules ALTER COLUMN id SET DEFAULT nextval('public.employee_schedules_id_seq'::regclass);


--
-- Name: employee_training_histories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_training_histories ALTER COLUMN id SET DEFAULT nextval('public.employee_training_histories_id_seq'::regclass);


--
-- Name: employee_types id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_types ALTER COLUMN id SET DEFAULT nextval('public.employee_types_id_seq'::regclass);


--
-- Name: employee_violation_histories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_violation_histories ALTER COLUMN id SET DEFAULT nextval('public.employee_violation_histories_id_seq'::regclass);


--
-- Name: employees id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees ALTER COLUMN id SET DEFAULT nextval('public.employees_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: fingerprint_logs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fingerprint_logs ALTER COLUMN id SET DEFAULT nextval('public.fingerprint_logs_id_seq'::regclass);


--
-- Name: holidays id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.holidays ALTER COLUMN id SET DEFAULT nextval('public.holidays_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: leave_requests id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_requests ALTER COLUMN id SET DEFAULT nextval('public.leave_requests_id_seq'::regclass);


--
-- Name: leave_types id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_types ALTER COLUMN id SET DEFAULT nextval('public.leave_types_id_seq'::regclass);


--
-- Name: location_logs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.location_logs ALTER COLUMN id SET DEFAULT nextval('public.location_logs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: performance_logs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.performance_logs ALTER COLUMN id SET DEFAULT nextval('public.performance_logs_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: schedule_template_details id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.schedule_template_details ALTER COLUMN id SET DEFAULT nextval('public.schedule_template_details_id_seq'::regclass);


--
-- Name: schedule_templates id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.schedule_templates ALTER COLUMN id SET DEFAULT nextval('public.schedule_templates_id_seq'::regclass);


--
-- Name: settings id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.settings ALTER COLUMN id SET DEFAULT nextval('public.settings_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: work_shifts id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.work_shifts ALTER COLUMN id SET DEFAULT nextval('public.work_shifts_id_seq'::regclass);


--
-- Data for Name: attendances; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.attendances (id, employee_id, date, check_in, check_out, latitude, longitude, method, status, notes, created_at, updated_at) FROM stdin;
1	28	2026-03-01	2026-03-01 06:53:15	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
2	10	2026-03-02	2026-03-02 06:46:10	2026-03-02 15:23:19	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
3	19	2026-03-02	2026-03-02 07:04:59	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
4	28	2026-03-02	\N	2026-03-02 07:05:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
5	9	2026-03-02	2026-03-02 07:06:29	2026-03-02 15:02:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
6	17	2026-03-02	2026-03-02 07:11:27	2026-03-02 16:30:26	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
7	21	2026-03-02	2026-03-02 07:17:11	2026-03-02 16:19:43	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
8	6	2026-03-02	2026-03-02 07:31:26	2026-03-02 16:08:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
9	11	2026-03-02	2026-03-02 07:46:42	2026-03-02 15:23:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
10	1	2026-03-02	2026-03-02 07:48:51	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
11	27	2026-03-02	2026-03-02 07:49:07	2026-03-02 15:24:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
12	15	2026-03-02	2026-03-02 07:51:59	2026-03-02 15:28:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
13	22	2026-03-02	2026-03-02 07:52:02	2026-03-02 15:28:15	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
14	4	2026-03-02	2026-03-02 07:56:01	2026-03-02 15:29:07	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
15	16	2026-03-02	2026-03-02 07:56:15	2026-03-02 15:23:33	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
16	23	2026-03-02	2026-03-02 07:59:39	2026-03-02 15:17:37	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
17	5	2026-03-02	2026-03-02 08:00:01	2026-03-02 15:23:41	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
18	12	2026-03-02	2026-03-02 08:00:30	2026-03-02 15:28:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
19	7	2026-03-02	2026-03-02 08:00:46	2026-03-02 16:04:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
20	3	2026-03-02	2026-03-02 08:00:59	2026-03-02 15:10:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
21	24	2026-03-02	2026-03-02 08:01:25	2026-03-02 15:28:27	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
22	2	2026-03-02	2026-03-02 08:02:04	2026-03-02 15:45:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
23	14	2026-03-02	2026-03-02 08:04:16	2026-03-02 16:12:04	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
24	13	2026-03-02	2026-03-02 08:08:18	2026-03-02 15:49:57	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
25	25	2026-03-02	2026-03-02 08:10:36	2026-03-02 15:33:54	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
26	8	2026-03-02	2026-03-02 08:11:17	2026-03-02 15:23:47	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
27	26	2026-03-02	2026-03-02 08:23:14	2026-03-02 15:31:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
28	32	2026-03-02	2026-03-02 08:28:04	2026-03-02 15:25:38	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
29	20	2026-03-02	2026-03-02 08:37:23	2026-03-02 17:05:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
30	31	2026-03-02	2026-03-02 08:53:12	2026-03-02 16:09:30	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
31	28	2026-03-03	2026-03-03 06:45:45	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
32	19	2026-03-03	\N	2026-03-03 07:05:27	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
33	17	2026-03-03	2026-03-03 07:21:38	2026-03-03 16:41:00	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
34	26	2026-03-03	2026-03-03 07:22:09	2026-03-03 16:21:03	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
35	13	2026-03-03	2026-03-03 08:26:39	2026-03-03 16:22:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
36	31	2026-03-03	2026-03-03 08:33:48	2026-03-03 15:46:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
37	6	2026-03-03	2026-03-03 09:10:33	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
38	20	2026-03-03	2026-03-03 09:37:25	2026-03-03 18:13:32	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
39	29	2026-03-03	\N	2026-03-03 20:11:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
40	10	2026-03-04	2026-03-04 06:50:02	2026-03-04 15:24:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
41	28	2026-03-04	\N	2026-03-04 07:04:14	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
42	19	2026-03-04	2026-03-04 07:11:50	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
43	30	2026-03-04	2026-03-04 07:18:04	2026-03-04 15:52:39	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
44	17	2026-03-04	2026-03-04 07:19:50	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
45	3	2026-03-04	2026-03-04 07:35:11	2026-03-04 15:02:43	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
46	23	2026-03-04	2026-03-04 07:42:17	2026-03-04 15:02:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
47	6	2026-03-04	2026-03-04 07:45:47	2026-03-04 15:14:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
48	1	2026-03-04	2026-03-04 07:46:58	2026-03-04 16:08:02	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
49	32	2026-03-04	2026-03-04 07:47:56	2026-03-04 15:00:39	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
50	5	2026-03-04	2026-03-04 07:50:37	2026-03-04 15:20:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
51	12	2026-03-04	2026-03-04 07:53:24	2026-03-04 15:44:48	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
52	21	2026-03-04	2026-03-04 07:57:02	2026-03-04 15:15:14	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
53	4	2026-03-04	2026-03-04 08:02:03	2026-03-04 15:01:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
54	2	2026-03-04	2026-03-04 08:02:14	2026-03-04 15:17:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
55	14	2026-03-04	2026-03-04 08:03:25	2026-03-04 16:08:51	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
56	24	2026-03-04	2026-03-04 08:04:36	2026-03-04 15:02:02	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
57	11	2026-03-04	2026-03-04 08:06:10	2026-03-04 15:24:35	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
58	7	2026-03-04	2026-03-04 08:18:36	2026-03-04 15:50:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
59	22	2026-03-04	2026-03-04 08:20:11	2026-03-04 15:51:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
60	15	2026-03-04	2026-03-04 08:20:23	2026-03-04 15:51:14	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
61	25	2026-03-04	2026-03-04 08:21:36	2026-03-04 16:08:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
62	9	2026-03-04	2026-03-04 09:42:29	2026-03-04 16:23:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
63	28	2026-03-05	2026-03-05 06:41:42	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
64	29	2026-03-05	2026-03-05 07:11:00	2026-03-05 20:12:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
65	19	2026-03-05	\N	2026-03-05 07:16:29	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
66	17	2026-03-05	\N	2026-03-05 15:34:27	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
67	27	2026-03-05	2026-03-05 07:36:41	2026-03-05 16:48:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
68	12	2026-03-05	2026-03-05 07:53:30	2026-03-05 15:25:57	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
69	4	2026-03-05	2026-03-05 07:57:30	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
70	26	2026-03-05	2026-03-05 07:59:46	2026-03-05 17:17:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
71	16	2026-03-05	2026-03-05 08:07:47	2026-03-05 15:28:34	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
72	6	2026-03-05	2026-03-05 09:11:18	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
73	30	2026-03-06	2026-03-06 06:37:31	2026-03-06 16:39:02	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
74	28	2026-03-06	\N	2026-03-06 07:06:21	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
75	19	2026-03-06	2026-03-06 07:06:38	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
76	3	2026-03-06	2026-03-06 07:16:03	2026-03-06 16:14:51	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
77	17	2026-03-06	2026-03-06 07:28:06	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
78	27	2026-03-06	2026-03-06 07:40:18	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
79	32	2026-03-06	2026-03-06 07:45:07	2026-03-06 15:52:47	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
80	21	2026-03-06	2026-03-06 07:46:23	2026-03-06 15:33:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
81	10	2026-03-06	2026-03-06 07:50:32	2026-03-06 15:35:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
82	4	2026-03-06	2026-03-06 07:52:10	2026-03-06 15:47:44	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
83	5	2026-03-06	2026-03-06 07:53:01	2026-03-06 16:07:21	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
84	22	2026-03-06	2026-03-06 07:57:12	2026-03-06 16:35:57	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
85	15	2026-03-06	2026-03-06 07:57:18	2026-03-06 15:38:04	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
86	1	2026-03-06	2026-03-06 07:57:28	2026-03-06 16:04:06	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
87	12	2026-03-06	2026-03-06 07:57:33	2026-03-06 15:58:59	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
88	2	2026-03-06	2026-03-06 08:00:34	2026-03-06 16:05:32	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
89	6	2026-03-06	2026-03-06 08:01:42	2026-03-06 16:25:00	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
90	24	2026-03-06	2026-03-06 08:03:30	2026-03-06 15:38:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
91	11	2026-03-06	2026-03-06 08:07:34	2026-03-06 15:44:21	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
92	16	2026-03-06	2026-03-06 08:10:48	2026-03-06 16:37:50	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
93	14	2026-03-06	2026-03-06 08:13:00	2026-03-06 16:33:19	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
94	25	2026-03-06	2026-03-06 08:27:14	2026-03-06 16:12:04	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
95	13	2026-03-06	2026-03-06 08:30:23	2026-03-06 16:49:00	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
96	20	2026-03-06	2026-03-06 08:34:11	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
97	9	2026-03-06	2026-03-06 08:45:35	2026-03-06 15:49:18	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
98	7	2026-03-06	2026-03-06 08:56:55	2026-03-06 17:30:03	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
99	31	2026-03-06	2026-03-06 09:06:07	2026-03-06 17:02:47	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
100	19	2026-03-07	\N	2026-03-07 07:01:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
101	4	2026-03-07	2026-03-07 10:46:13	2026-03-07 16:55:50	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
102	32	2026-03-07	2026-03-07 10:46:41	2026-03-07 16:56:17	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
103	28	2026-03-07	2026-03-07 18:55:49	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
104	28	2026-03-08	2026-03-08 06:46:12	2026-03-08 06:28:29	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
105	30	2026-03-09	2026-03-09 06:31:17	2026-03-09 15:42:39	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
106	10	2026-03-09	2026-03-09 06:42:52	2026-03-09 15:09:22	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
107	17	2026-03-09	2026-03-09 06:59:15	2026-03-09 16:17:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
108	28	2026-03-09	\N	2026-03-09 07:10:18	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
109	19	2026-03-09	2026-03-09 07:14:24	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
110	26	2026-03-09	2026-03-09 07:26:12	2026-03-09 17:39:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
111	3	2026-03-09	2026-03-09 07:33:33	2026-03-09 16:28:05	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
112	27	2026-03-09	2026-03-09 07:42:07	2026-03-09 15:21:37	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
113	20	2026-03-09	2026-03-09 07:44:32	2026-03-09 17:12:22	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
114	6	2026-03-09	2026-03-09 07:45:07	2026-03-09 15:20:34	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
115	8	2026-03-09	2026-03-09 07:48:36	2026-03-09 15:26:33	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
116	1	2026-03-09	2026-03-09 07:48:51	2026-03-09 15:40:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
117	32	2026-03-09	2026-03-09 07:51:01	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
118	5	2026-03-09	2026-03-09 07:53:36	2026-03-09 15:28:20	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
119	4	2026-03-09	2026-03-09 07:55:09	2026-03-09 16:35:59	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
120	11	2026-03-09	2026-03-09 07:55:53	2026-03-09 15:09:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
121	14	2026-03-09	2026-03-09 07:56:24	2026-03-09 15:17:55	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
122	2	2026-03-09	2026-03-09 07:58:56	2026-03-09 15:33:05	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
123	16	2026-03-09	2026-03-09 07:59:40	2026-03-09 15:27:41	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
124	7	2026-03-09	2026-03-09 08:00:24	2026-03-09 15:10:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
125	25	2026-03-09	2026-03-09 08:01:24	2026-03-09 16:31:16	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
126	24	2026-03-09	2026-03-09 08:02:52	2026-03-09 16:27:46	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
127	22	2026-03-09	2026-03-09 08:05:27	2026-03-09 15:27:33	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
128	15	2026-03-09	2026-03-09 08:05:36	2026-03-09 15:27:30	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
129	12	2026-03-09	2026-03-09 08:06:37	2026-03-09 16:34:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
130	13	2026-03-09	2026-03-09 08:26:39	2026-03-09 15:35:22	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
131	31	2026-03-09	2026-03-09 08:26:46	2026-03-09 15:35:14	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
132	9	2026-03-09	2026-03-09 08:47:07	2026-03-09 16:46:21	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
133	28	2026-03-10	2026-03-10 06:43:30	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
134	29	2026-03-10	2026-03-10 06:59:33	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
135	19	2026-03-10	\N	2026-03-10 07:12:26	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
136	17	2026-03-10	2026-03-10 07:35:02	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
137	32	2026-03-10	2026-03-10 07:44:34	2026-03-10 15:31:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
138	30	2026-03-10	2026-03-10 07:55:37	2026-03-10 14:49:58	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
139	24	2026-03-10	2026-03-10 08:05:33	2026-03-10 15:48:57	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
140	6	2026-03-10	2026-03-10 08:41:23	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
141	21	2026-03-11	2026-03-11 07:01:47	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
142	19	2026-03-11	2026-03-11 07:10:17	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
143	17	2026-03-11	2026-03-11 07:11:15	2026-03-11 15:28:05	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
144	18	2026-03-11	2026-03-11 07:16:09	2026-03-11 15:23:40	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
145	28	2026-03-11	\N	2026-03-11 07:23:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
146	1	2026-03-11	2026-03-11 07:47:03	2026-03-11 16:12:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
147	29	2026-03-11	2026-03-11 07:50:18	2026-03-11 15:51:47	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
148	12	2026-03-11	2026-03-11 07:53:16	2026-03-11 17:25:29	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
149	30	2026-03-11	2026-03-11 08:02:50	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
150	10	2026-03-12	2026-03-12 06:36:34	2026-03-12 15:16:22	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
151	9	2026-03-12	2026-03-12 06:40:32	2026-03-12 16:08:40	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
152	28	2026-03-12	2026-03-12 06:50:50	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
153	19	2026-03-12	\N	2026-03-12 06:59:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
154	18	2026-03-12	2026-03-12 07:07:49	2026-03-12 16:16:39	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
155	26	2026-03-12	2026-03-12 07:11:12	2026-03-12 15:16:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
156	3	2026-03-12	2026-03-12 07:24:46	2026-03-12 15:15:25	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
157	8	2026-03-12	2026-03-12 07:34:07	2026-03-12 15:27:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
158	23	2026-03-12	2026-03-12 07:35:13	2026-03-12 15:43:09	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
159	6	2026-03-12	2026-03-12 07:36:44	2026-03-12 15:21:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
160	11	2026-03-12	2026-03-12 07:52:16	2026-03-12 15:21:41	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
161	22	2026-03-12	2026-03-12 07:55:31	2026-03-12 15:37:55	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
162	15	2026-03-12	2026-03-12 07:55:42	2026-03-12 15:37:41	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
163	4	2026-03-12	2026-03-12 07:57:45	2026-03-12 16:16:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
164	5	2026-03-12	2026-03-12 07:59:52	2026-03-12 15:38:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
165	27	2026-03-12	2026-03-12 08:01:28	2026-03-12 15:17:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
166	2	2026-03-12	2026-03-12 08:03:45	2026-03-12 15:35:43	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
167	20	2026-03-12	2026-03-12 08:07:04	2026-03-12 17:01:14	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
168	16	2026-03-12	2026-03-12 08:09:18	2026-03-12 15:37:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
169	14	2026-03-12	2026-03-12 08:17:37	2026-03-12 17:19:09	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
170	7	2026-03-12	2026-03-12 08:21:30	2026-03-12 15:37:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
171	21	2026-03-12	2026-03-12 08:22:20	2026-03-12 15:38:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
172	31	2026-03-12	2026-03-12 08:37:48	2026-03-12 18:26:17	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
173	13	2026-03-12	2026-03-12 08:41:37	2026-03-12 17:43:15	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
174	32	2026-03-12	\N	2026-03-12 16:16:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
175	26	2026-03-13	2026-03-13 06:55:05	2026-03-13 16:46:25	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
176	30	2026-03-13	2026-03-13 07:07:11	2026-03-13 16:09:17	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
177	19	2026-03-13	2026-03-13 07:09:21	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
178	18	2026-03-13	2026-03-13 07:11:46	2026-03-13 20:00:07	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
179	28	2026-03-13	\N	2026-03-13 07:15:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
180	6	2026-03-13	2026-03-13 07:34:15	2026-03-13 16:47:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
181	8	2026-03-13	2026-03-13 07:37:47	2026-03-13 19:42:40	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
182	3	2026-03-13	2026-03-13 07:37:59	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
183	23	2026-03-13	2026-03-13 07:46:21	2026-03-13 21:39:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
184	21	2026-03-13	2026-03-13 07:47:45	2026-03-13 16:45:15	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
185	1	2026-03-13	2026-03-13 07:55:07	2026-03-13 15:44:43	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
186	11	2026-03-13	2026-03-13 08:00:15	2026-03-13 18:44:02	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
187	20	2026-03-13	2026-03-13 08:01:01	2026-03-13 18:49:37	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
188	4	2026-03-13	2026-03-13 08:02:32	2026-03-13 15:31:06	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
189	12	2026-03-13	2026-03-13 08:03:17	2026-03-13 16:17:56	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
190	24	2026-03-13	2026-03-13 08:03:57	2026-03-13 15:40:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
191	16	2026-03-13	2026-03-13 08:04:39	2026-03-13 16:46:47	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
192	5	2026-03-13	2026-03-13 08:08:04	2026-03-13 16:20:58	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
193	22	2026-03-13	2026-03-13 08:08:45	2026-03-13 18:44:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
194	15	2026-03-13	2026-03-13 08:09:03	2026-03-13 16:46:40	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
195	25	2026-03-13	2026-03-13 08:16:02	2026-03-13 18:48:55	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
196	32	2026-03-13	2026-03-13 08:16:25	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
197	14	2026-03-13	2026-03-13 08:20:59	2026-03-13 18:21:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
198	9	2026-03-13	2026-03-13 08:23:39	2026-03-13 15:33:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
199	7	2026-03-13	2026-03-13 08:23:45	2026-03-13 18:44:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
200	2	2026-03-13	2026-03-13 08:24:22	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
201	31	2026-03-13	2026-03-13 08:58:23	2026-03-13 18:49:09	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
202	10	2026-03-13	2026-03-13 08:58:44	2026-03-13 18:43:48	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
203	13	2026-03-13	2026-03-13 09:22:15	2026-03-13 18:48:47	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
204	27	2026-03-13	2026-03-13 09:52:07	2026-03-13 19:23:42	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
205	19	2026-03-14	\N	2026-03-14 07:25:33	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
206	28	2026-03-15	2026-03-15 06:51:31	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
207	19	2026-03-16	2026-03-16 07:10:48	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
208	18	2026-03-16	2026-03-16 07:26:39	2026-03-16 15:58:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
209	28	2026-03-16	\N	2026-03-16 07:31:43	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
210	11	2026-03-16	2026-03-16 07:54:37	2026-03-16 15:55:29	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
211	14	2026-03-16	2026-03-16 07:55:26	2026-03-16 18:05:48	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
212	28	2026-03-17	2026-03-17 07:14:52	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
213	17	2026-03-17	2026-03-17 07:15:08	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
214	19	2026-03-17	\N	2026-03-17 07:23:08	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
215	6	2026-03-17	\N	2026-03-17 15:17:41	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
216	5	2026-03-17	\N	2026-03-17 15:54:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
217	2	2026-03-17	\N	2026-03-17 15:25:53	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
218	19	2026-03-18	2026-03-18 07:19:33	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
219	28	2026-03-18	\N	2026-03-18 07:33:04	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
220	17	2026-03-18	2026-03-18 08:03:07	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
221	28	2026-03-19	2026-03-19 06:55:49	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
222	19	2026-03-19	\N	2026-03-19 07:13:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
223	18	2026-03-19	2026-03-19 07:49:16	2026-03-19 15:54:17	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
224	28	2026-03-20	2026-03-20 18:49:58	2026-03-20 07:25:05	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
225	28	2026-03-21	\N	2026-03-21 05:01:39	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
226	18	2026-03-21	2026-03-21 14:35:31	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
227	19	2026-03-21	2026-03-21 18:58:29	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
228	28	2026-03-22	2026-03-22 17:29:58	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
229	19	2026-03-22	\N	2026-03-22 18:27:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
230	19	2026-03-23	2026-03-23 07:38:42	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
231	28	2026-03-23	\N	2026-03-23 07:44:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
232	18	2026-03-23	2026-03-23 08:09:27	2026-03-23 16:20:06	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
233	28	2026-03-24	2026-03-24 07:05:46	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
234	19	2026-03-24	\N	2026-03-24 07:22:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
235	4	2026-03-25	2026-03-25 07:14:57	2026-03-25 18:08:07	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
236	19	2026-03-25	2026-03-25 07:20:45	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
237	18	2026-03-25	2026-03-25 07:29:48	2026-03-25 16:11:32	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
238	28	2026-03-25	\N	2026-03-25 07:31:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
239	15	2026-03-25	2026-03-25 07:52:23	2026-03-25 16:09:45	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
240	23	2026-03-25	2026-03-25 08:07:40	2026-03-25 17:03:27	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
241	28	2026-03-26	2026-03-26 06:42:10	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
242	19	2026-03-26	\N	2026-03-26 07:05:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
243	10	2026-03-26	2026-03-26 07:26:14	2026-03-26 16:01:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
244	7	2026-03-26	2026-03-26 07:36:58	2026-03-26 16:06:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
245	22	2026-03-26	2026-03-26 07:53:03	2026-03-26 16:06:03	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
246	19	2026-03-27	2026-03-27 07:01:31	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
247	18	2026-03-27	2026-03-27 07:13:47	2026-03-27 16:43:13	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
248	28	2026-03-27	\N	2026-03-27 07:17:42	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
249	16	2026-03-27	\N	2026-03-27 16:39:55	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
250	31	2026-03-27	2026-03-27 08:21:51	2026-03-27 16:32:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
251	19	2026-03-28	\N	2026-03-28 06:46:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
252	28	2026-03-29	2026-03-29 07:08:06	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
253	8	2026-03-30	2026-03-30 06:29:52	2026-03-30 16:30:43	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
254	18	2026-03-30	2026-03-30 06:45:19	2026-03-30 16:46:34	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
255	19	2026-03-30	2026-03-30 07:05:08	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
256	28	2026-03-30	\N	2026-03-30 07:10:59	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
257	27	2026-03-30	2026-03-30 07:11:35	2026-03-30 16:37:09	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
258	6	2026-03-30	2026-03-30 07:11:42	2026-03-30 16:25:57	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
259	21	2026-03-30	2026-03-30 07:13:59	2026-03-30 16:04:28	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
260	23	2026-03-30	2026-03-30 07:17:32	2026-03-30 16:02:08	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
261	9	2026-03-30	2026-03-30 07:18:26	2026-03-30 15:15:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
262	12	2026-03-30	2026-03-30 07:20:17	2026-03-30 16:29:31	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
263	15	2026-03-30	2026-03-30 07:23:16	2026-03-30 16:20:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
264	22	2026-03-30	2026-03-30 07:23:21	2026-03-30 16:20:18	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
265	11	2026-03-30	2026-03-30 07:25:42	2026-03-30 16:29:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
266	2	2026-03-30	2026-03-30 07:25:53	2026-03-30 16:18:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
267	32	2026-03-30	2026-03-30 07:26:00	2026-03-30 16:17:53	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
268	3	2026-03-30	2026-03-30 07:28:19	2026-03-30 16:12:42	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
269	5	2026-03-30	2026-03-30 07:29:32	2026-03-30 16:31:03	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
270	24	2026-03-30	2026-03-30 07:29:36	2026-03-30 16:14:37	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
271	20	2026-03-30	2026-03-30 07:31:01	2026-03-30 17:51:23	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
272	4	2026-03-30	2026-03-30 07:34:35	2026-03-30 16:13:56	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
273	7	2026-03-30	2026-03-30 07:36:33	2026-03-30 16:20:01	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
274	10	2026-03-30	2026-03-30 07:38:14	2026-03-30 16:38:00	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
275	26	2026-03-30	2026-03-30 07:39:02	2026-03-30 16:07:15	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
276	16	2026-03-30	2026-03-30 07:39:15	2026-03-30 16:30:24	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
277	25	2026-03-30	2026-03-30 07:40:58	2026-03-30 16:46:25	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
278	31	2026-03-30	2026-03-30 08:02:20	2026-03-30 17:36:00	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
279	13	2026-03-30	2026-03-30 08:02:22	2026-03-30 16:54:17	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
280	14	2026-03-30	2026-03-30 08:02:27	2026-03-30 17:02:03	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
281	1	2026-03-30	2026-03-30 08:18:46	2026-03-30 16:42:32	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
282	9	2026-03-31	2026-03-31 06:29:40	2026-03-31 17:34:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
283	28	2026-03-31	2026-03-31 06:34:45	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
284	21	2026-03-31	2026-03-31 06:36:02	2026-03-31 16:09:10	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
285	8	2026-03-31	2026-03-31 06:40:24	2026-03-31 16:03:11	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
286	18	2026-03-31	2026-03-31 06:50:32	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
287	10	2026-03-31	2026-03-31 06:50:53	\N	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
288	19	2026-03-31	\N	2026-03-31 06:56:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
289	1	2026-03-31	2026-03-31 07:17:02	2026-03-31 16:07:48	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
290	32	2026-03-31	2026-03-31 07:20:54	2026-03-31 16:18:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
291	23	2026-03-31	2026-03-31 07:21:18	2026-03-31 16:05:57	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
292	14	2026-03-31	2026-03-31 07:21:26	2026-03-31 16:07:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
293	22	2026-03-31	2026-03-31 07:24:26	2026-03-31 16:29:51	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
294	15	2026-03-31	2026-03-31 07:24:31	2026-03-31 16:29:28	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
295	5	2026-03-31	2026-03-31 07:27:49	2026-03-31 16:04:56	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
296	6	2026-03-31	2026-03-31 07:29:13	2026-03-31 16:16:49	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
297	4	2026-03-31	2026-03-31 07:30:25	2026-03-31 16:14:03	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
298	3	2026-03-31	2026-03-31 07:31:24	2026-03-31 17:20:52	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
299	27	2026-03-31	2026-03-31 07:34:05	2026-03-31 16:23:08	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
300	31	2026-03-31	2026-03-31 07:35:34	2026-03-31 17:22:08	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
301	24	2026-03-31	2026-03-31 07:36:27	2026-03-31 16:12:46	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
302	2	2026-03-31	2026-03-31 07:38:15	2026-03-31 17:21:58	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
303	11	2026-03-31	2026-03-31 07:38:33	2026-03-31 16:16:36	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
304	26	2026-03-31	2026-03-31 07:39:11	2026-03-31 17:31:00	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
305	16	2026-03-31	2026-03-31 07:43:01	2026-03-31 16:31:19	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
306	7	2026-03-31	2026-03-31 07:45:01	2026-03-31 16:31:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
307	12	2026-03-31	2026-03-31 07:45:53	2026-03-31 16:58:17	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
308	25	2026-03-31	2026-03-31 07:52:02	2026-03-31 16:40:28	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
309	20	2026-03-31	2026-03-31 07:55:32	2026-03-31 17:07:16	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
310	13	2026-03-31	2026-03-31 08:15:07	2026-03-31 17:07:12	\N	\N	fingerprint	present	\N	2026-04-15 03:11:43	2026-04-15 03:11:43
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: employee_children_birth_certificates; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_children_birth_certificates (id, employee_id, child_name, birth_date, certificate_path, created_at, updated_at, relationship) FROM stdin;
\.


--
-- Data for Name: employee_education_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_education_histories (id, employee_id, level, institution_name, major, year_start, year_end, gpa, is_last, certificate_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employee_job_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_job_histories (id, employee_id, "position", work_unit, start_date, end_date, decree_number, decree_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employee_placement_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_placement_histories (id, employee_id, work_unit, "position", start_date, end_date, notes, decree_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employee_rank_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_rank_histories (id, employee_id, rank, grade, effective_date, decree_number, decree_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employee_schedules; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_schedules (id, employee_id, date, shift_id, is_wfh, status, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employee_training_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_training_histories (id, employee_id, training_name, organizer, start_date, end_date, certificate_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employee_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_types (id, name, created_at, updated_at) FROM stdin;
1	ASN	2026-04-14 11:37:11	2026-04-14 11:37:11
2	NON ASN	2026-04-14 11:37:11	2026-04-14 11:37:11
3	Security	2026-04-14 11:37:11	2026-04-14 11:37:11
4	Tenaga Pendukung	2026-04-14 11:37:11	2026-04-14 11:37:11
\.


--
-- Data for Name: employee_violation_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employee_violation_histories (id, employee_id, violation_type, date, sanction, notes, evidence_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: employees; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.employees (id, name, nip, nik, employee_type_id, "position", work_unit, phone, email, address, status, join_date, created_at, updated_at, base_allowance, place_of_birth, date_of_birth, gender, religion, marital_status, blood_type, photo_path, ktp_path, kk_path, npwp_path, bpjs_path, last_education, current_education, schedule_template_id) FROM stdin;
1	Qira'ah Hafizhulah Syafra M, S.IP	199909072025051002	7315040709990000	1	Penata Kelola Pengawasan Pemilihan Umum Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Pinrang	1999-09-07	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Ilmu Politik	\N	1
3	Nana Rukmana, S.H., M.H	197202142000031004	3210071402720041	1	Kepala Sekretariat	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1972-02-14	L	\N	\N	\N	\N	\N	\N	\N	\N	S2 Ilmu Hukum	\N	1
4	Pipin Alapiah, S.H	200207252025052004	3210126507020001	1	Analis Hukum Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	2002-07-25	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Hukum	\N	1
7	Rani Hanurawat Sukma, S.Pd	199212162025212037	3210205612920021	1	Perencana Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1992-12-16	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Pendidikan Bahasa Inggris	\N	1
8	Muhamad Samsudin, S.H	197904202024211007	3208312004790001	1	Penata Kelola Pengawasan Pemilihan Umum Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Kuningan	1979-04-10	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Hukum	\N	1
9	Erry Sukmana, S.T	197611012005011007	3210040111760021	1	Kepala Subbagian Hukum, Hubungan Masyarakat, Data dan Informasi	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Karawang	1976-11-01	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Teknik Informatika	\N	1
10	Niptah Parid, SIP	199203162025211032	3210261603920041	1	Pranata Sumber Daya Manusia Aparatur Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1988-03-16	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Administrasi Negara	\N	1
11	Sevy Saeful Nuryadin, S.T.	198604052025211037	3273200504860002	1	Pranata Komputer Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1990-02-02	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Teknik Informatika	\N	1
12	Doni Irwandi, S.E	19881128202321000	3211112811880000	1	Perencana Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Sumedang	1988-11-20	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Manajemen	\N	1
13	Taufik Hidayat, Hub., Int	199503032023211019	3210230303950022	1	Ahli Pertama Pranata Hubungan Masyarakat	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1995-03-03	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Hub Int	\N	1
14	Ismet Suwandi	199204252025211025	3210082504920001	1	Pengadministrasi Perkantoran	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1984-04-25	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	1
16	Sri Amaliah Pamungkas, S.H	198904062025212033	3210114604890081	1	Analis Hukum Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1989-04-06	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Hukum	\N	1
22	Gia Grirahayu Nur, S.E	199501212025212030	3210076101950021	1	Arsiparis Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1995-01-21	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Ilmu Pemerintahan	\N	1
23	Maman Sadiman, S.IP., M.Si	198510102025211043	3210071010850101	1	Penata Kelola Pengawasan Pemilu Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1985-10-10	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Administrasi Negara	\N	1
24	Marjuki, S.IP.	198508232010011000	32091730039900005	1	Penata Layanan Operasional	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Cirebon	1999-03-30	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Pendidikan Bahasa Inggris	\N	1
25	Muhamad Reza Gumilar, S.T	199005042025211037	3210200405900021	1	Pranata Komputer Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1959-09-04	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Teknik Informatika	\N	1
26	Utang Supriatna, S.IP	197111052008011006	3210180511710000	1	Kepala Subbagian Pengawasan Pemilu	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1971-09-05	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Administrasi Negara	\N	1
27	Yadi Supriyadi, S.Sos.	198608062024211016	3211180608860007	1	Penata Kelola Pengawasan Pemilihan Umum Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1986-06-08	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Administrasi Negara	\N	1
30	Eko Septianingrum	200009042020122003	200009042020122003	1	Pengadministrasi Umum	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Blora	2000-09-04	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Hukum	\N	1
31	Riska Kurnia Nawangwulan, S.H	199609222024212033	3210236209960061	1	Penata Kelola Pengawasan Pemilihan Umum Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Majalengka	1990-03-26	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Hukum	\N	1
32	Estu Ghita Wahyuningsih, S.E	199604272025052003	3208116704960002	1	Analis Pengelolaan Keuangan APBN Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 02:43:47	\N	Kuningan	1996-04-27	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Perbankan Syariah	\N	1
2	Dian Supriyanto, S.Hut.T., M.Si	197408151993011001	7471091508740000	1	Kepala Subbagian Administrasi	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:15:05	\N	Indramayu	1974-08-15	L	\N	\N	\N	\N	\N	\N	\N	\N	S2 Perencanaan Pembangunan Wilayah	\N	1
6	Dadan Darmawan	197306012025211015	3210200106730001	1	Pengadministrasi Perkantoran	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:15:13	\N	Majalengka	1975-09-08	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	1
5	Didi Junaedi	197509082025211014	3210070809750041	1	Pengadministrasi Perkantoran	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:15:31	\N	Majalengka	1973-06-01	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	1
20	Andry Latif Iskandar, S.E	199301092025211019	3211240901930002	1	Analis Kebijakan Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:40:51	\N	Sumedang	1990-09-20	L	\N	\N	\N	\N	\N	\N	\N	\N	S1 Akuntansi	\N	1
15	Ani Mulyani, S.Si	198812292025212018	3210066912880001	1	Analis Kebijakan Ahli Pertama	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:44:01	\N	Kuningan	1981-02-19	P	\N	\N	\N	\N	\N	\N	\N	\N	S1 Biologi	\N	1
29	Bayu Indra Pratama, S.IP	198508232010011009	3209392308850001	1	Analis Materi Sidang	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:44:23	\N	Cirebon	1985-08-23	L	\N	\N	\N	\N	\N	\N	\N	\N	SMK Kehutanan	\N	1
18	Egi Indra Permana	\N	0018	2	PRAMUBAKTI	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:49:59	\N	\N	\N	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	4
19	Herna Hernawan	\N	0019	2	SATUAN	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:50:22	\N	\N	\N	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	2
28	Majid Nurhidayat	\N	0028	2	\N	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:50:38	\N	\N	\N	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	3
17	Dani Arief Rajasawardana	\N	3210162204780001	2	PRAMUBAKTI	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:51:21	\N	\N	\N	L	\N	\N	\N	\N	\N	\N	\N	\N	SLTA/SMA Sederajat	\N	5
21	Muhammad Muslimin, S.Hut.T., M.H.	197311061992031002	1571070611730021	1	Penelaah Teknis Kebijakan	Sekretariat	\N	\N	Bawaslu Kabupaten Majalengka	active	2026-04-15	2026-04-15 02:43:47	2026-04-15 03:14:41	\N	Tebing Tinggi	1973-11-06	L	\N	\N	\N	\N	\N	\N	\N	\N	S2 Magister Hukum	\N	1
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: fingerprint_logs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.fingerprint_logs (id, employee_id, datetime, device_id, raw_data, created_at, updated_at, event_type) FROM stdin;
1	28	2026-03-01 06:53:15	1	28\t2026-03-01 06:53:15\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
2	10	2026-03-02 06:46:10	1	10\t2026-03-02 06:46:10\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
3	10	2026-03-02 06:46:18	1	10\t2026-03-02 06:46:18\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
4	19	2026-03-02 07:04:59	1	19\t2026-03-02 07:04:59\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
5	28	2026-03-02 07:05:11	1	28\t2026-03-02 07:05:11\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
6	9	2026-03-02 07:06:29	1	9\t2026-03-02 07:06:29\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
7	17	2026-03-02 07:11:27	1	17\t2026-03-02 07:11:27\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
8	21	2026-03-02 07:17:11	1	21\t2026-03-02 07:17:11\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
9	6	2026-03-02 07:31:26	1	6\t2026-03-02 07:31:26\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
10	6	2026-03-02 07:31:31	1	6\t2026-03-02 07:31:31\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
11	11	2026-03-02 07:46:42	1	11\t2026-03-02 07:46:42\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
12	11	2026-03-02 07:46:47	1	11\t2026-03-02 07:46:47\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
13	11	2026-03-02 07:46:49	1	11\t2026-03-02 07:46:49\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
14	11	2026-03-02 07:46:51	1	11\t2026-03-02 07:46:51\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
15	11	2026-03-02 07:46:56	1	11\t2026-03-02 07:46:56\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
16	11	2026-03-02 07:46:58	1	11\t2026-03-02 07:46:58\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
17	11	2026-03-02 07:47:01	1	11\t2026-03-02 07:47:01\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
18	1	2026-03-02 07:48:51	1	1\t2026-03-02 07:48:51\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
19	1	2026-03-02 07:48:56	1	1\t2026-03-02 07:48:56\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
20	27	2026-03-02 07:49:07	1	27\t2026-03-02 07:49:07\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
21	27	2026-03-02 07:49:10	1	27\t2026-03-02 07:49:10\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
22	27	2026-03-02 07:49:13	1	27\t2026-03-02 07:49:13\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
23	27	2026-03-02 07:49:18	1	27\t2026-03-02 07:49:18\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
24	15	2026-03-02 07:51:59	1	15\t2026-03-02 07:51:59\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
25	22	2026-03-02 07:52:02	1	22\t2026-03-02 07:52:02\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
26	4	2026-03-02 07:56:01	1	4\t2026-03-02 07:56:01\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
27	4	2026-03-02 07:56:03	1	4\t2026-03-02 07:56:03\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
28	4	2026-03-02 07:56:05	1	4\t2026-03-02 07:56:05\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
29	16	2026-03-02 07:56:15	1	16\t2026-03-02 07:56:15\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
30	23	2026-03-02 07:59:39	1	23\t2026-03-02 07:59:39\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
31	5	2026-03-02 08:00:01	1	5\t2026-03-02 08:00:01\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
32	12	2026-03-02 08:00:30	1	12\t2026-03-02 08:00:30\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
33	12	2026-03-02 08:00:33	1	12\t2026-03-02 08:00:33\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
34	12	2026-03-02 08:00:35	1	12\t2026-03-02 08:00:35\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
35	7	2026-03-02 08:00:46	1	7\t2026-03-02 08:00:46\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
36	3	2026-03-02 08:00:59	1	3\t2026-03-02 08:00:59\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
37	24	2026-03-02 08:01:25	1	24\t2026-03-02 08:01:25\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
38	2	2026-03-02 08:02:04	1	2\t2026-03-02 08:02:04\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
39	14	2026-03-02 08:04:16	1	14\t2026-03-02 08:04:16\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
40	13	2026-03-02 08:08:18	1	13\t2026-03-02 08:08:18\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
41	25	2026-03-02 08:10:36	1	25\t2026-03-02 08:10:36\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
42	8	2026-03-02 08:11:17	1	8\t2026-03-02 08:11:17\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
43	26	2026-03-02 08:23:14	1	26\t2026-03-02 08:23:14\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
44	32	2026-03-02 08:28:04	1	32\t2026-03-02 08:28:04\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
45	20	2026-03-02 08:37:23	1	20\t2026-03-02 08:37:23\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
46	31	2026-03-02 08:53:12	1	31\t2026-03-02 08:53:12\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
47	9	2026-03-02 15:02:24	1	9\t2026-03-02 15:02:24\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
48	3	2026-03-02 15:10:31	1	3\t2026-03-02 15:10:31\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
49	21	2026-03-02 15:13:56	1	21\t2026-03-02 15:13:56\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
50	10	2026-03-02 15:17:09	1	10\t2026-03-02 15:17:09\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
51	23	2026-03-02 15:17:37	1	23\t2026-03-02 15:17:37\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
52	12	2026-03-02 15:21:22	1	12\t2026-03-02 15:21:22\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
53	12	2026-03-02 15:21:24	1	12\t2026-03-02 15:21:24\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
54	12	2026-03-02 15:21:26	1	12\t2026-03-02 15:21:26\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
55	11	2026-03-02 15:23:07	1	11\t2026-03-02 15:23:07\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
56	11	2026-03-02 15:23:10	1	11\t2026-03-02 15:23:10\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
57	11	2026-03-02 15:23:12	1	11\t2026-03-02 15:23:12\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
58	11	2026-03-02 15:23:14	1	11\t2026-03-02 15:23:14\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
59	10	2026-03-02 15:23:17	1	10\t2026-03-02 15:23:17\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
60	10	2026-03-02 15:23:19	1	10\t2026-03-02 15:23:19\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
61	11	2026-03-02 15:23:21	1	11\t2026-03-02 15:23:21\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
62	11	2026-03-02 15:23:24	1	11\t2026-03-02 15:23:24\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
63	16	2026-03-02 15:23:33	1	16\t2026-03-02 15:23:33\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
64	5	2026-03-02 15:23:41	1	5\t2026-03-02 15:23:41\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
65	8	2026-03-02 15:23:47	1	8\t2026-03-02 15:23:47\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
66	27	2026-03-02 15:24:04	1	27\t2026-03-02 15:24:04\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
67	27	2026-03-02 15:24:12	1	27\t2026-03-02 15:24:12\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
68	32	2026-03-02 15:25:38	1	32\t2026-03-02 15:25:38\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
69	4	2026-03-02 15:26:01	1	4\t2026-03-02 15:26:01\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
70	15	2026-03-02 15:28:12	1	15\t2026-03-02 15:28:12\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
71	22	2026-03-02 15:28:15	1	22\t2026-03-02 15:28:15\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
72	12	2026-03-02 15:28:23	1	12\t2026-03-02 15:28:23\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
73	24	2026-03-02 15:28:27	1	24\t2026-03-02 15:28:27\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
74	4	2026-03-02 15:29:00	1	4\t2026-03-02 15:29:00\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
75	4	2026-03-02 15:29:02	1	4\t2026-03-02 15:29:02\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
76	4	2026-03-02 15:29:05	1	4\t2026-03-02 15:29:05\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
77	4	2026-03-02 15:29:07	1	4\t2026-03-02 15:29:07\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
78	26	2026-03-02 15:31:49	1	26\t2026-03-02 15:31:49\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
79	25	2026-03-02 15:33:54	1	25\t2026-03-02 15:33:54\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
80	2	2026-03-02 15:45:01	1	2\t2026-03-02 15:45:01\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
81	13	2026-03-02 15:49:57	1	13\t2026-03-02 15:49:57\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
82	7	2026-03-02 16:04:23	1	7\t2026-03-02 16:04:23\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
83	6	2026-03-02 16:08:13	1	6\t2026-03-02 16:08:13\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
84	31	2026-03-02 16:09:30	1	31\t2026-03-02 16:09:30\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
85	14	2026-03-02 16:12:04	1	14\t2026-03-02 16:12:04\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
86	21	2026-03-02 16:19:43	1	21\t2026-03-02 16:19:43\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
87	17	2026-03-02 16:30:26	1	17\t2026-03-02 16:30:26\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
88	20	2026-03-02 17:05:23	1	20\t2026-03-02 17:05:23\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
89	28	2026-03-03 06:45:45	1	28\t2026-03-03 06:45:45\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
90	19	2026-03-03 07:05:27	1	19\t2026-03-03 07:05:27\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
91	17	2026-03-03 07:21:38	1	17\t2026-03-03 07:21:38\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
92	26	2026-03-03 07:22:09	1	26\t2026-03-03 07:22:09\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
93	13	2026-03-03 08:26:39	1	13\t2026-03-03 08:26:39\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
94	31	2026-03-03 08:33:48	1	31\t2026-03-03 08:33:48\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
95	6	2026-03-03 09:10:33	1	6\t2026-03-03 09:10:33\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
96	20	2026-03-03 09:37:25	1	20\t2026-03-03 09:37:25\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
97	6	2026-03-03 14:47:43	1	6\t2026-03-03 14:47:43\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
98	31	2026-03-03 15:46:31	1	31\t2026-03-03 15:46:31\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
99	26	2026-03-03 16:21:03	1	26\t2026-03-03 16:21:03\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
100	13	2026-03-03 16:22:01	1	13\t2026-03-03 16:22:01\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
101	17	2026-03-03 16:41:00	1	17\t2026-03-03 16:41:00\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
102	20	2026-03-03 17:32:31	1	20\t2026-03-03 17:32:31\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
103	20	2026-03-03 17:39:59	1	20\t2026-03-03 17:39:59\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
104	20	2026-03-03 18:13:32	1	20\t2026-03-03 18:13:32\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
105	29	2026-03-03 20:11:31	1	29\t2026-03-03 20:11:31\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
106	10	2026-03-04 06:50:02	1	10\t2026-03-04 06:50:02\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
107	28	2026-03-04 07:04:14	1	28\t2026-03-04 07:04:14\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
108	19	2026-03-04 07:11:50	1	19\t2026-03-04 07:11:50\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
109	30	2026-03-04 07:18:04	1	30\t2026-03-04 07:18:04\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
110	17	2026-03-04 07:19:50	1	17\t2026-03-04 07:19:50\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
111	3	2026-03-04 07:35:11	1	3\t2026-03-04 07:35:11\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
112	23	2026-03-04 07:42:17	1	23\t2026-03-04 07:42:17\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
113	6	2026-03-04 07:45:47	1	6\t2026-03-04 07:45:47\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
114	6	2026-03-04 07:45:53	1	6\t2026-03-04 07:45:53\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
115	1	2026-03-04 07:46:58	1	1\t2026-03-04 07:46:58\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
116	1	2026-03-04 07:47:03	1	1\t2026-03-04 07:47:03\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
117	32	2026-03-04 07:47:56	1	32\t2026-03-04 07:47:56\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
118	5	2026-03-04 07:50:37	1	5\t2026-03-04 07:50:37\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
119	12	2026-03-04 07:53:24	1	12\t2026-03-04 07:53:24\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
120	12	2026-03-04 07:53:26	1	12\t2026-03-04 07:53:26\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
121	12	2026-03-04 07:53:29	1	12\t2026-03-04 07:53:29\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
122	21	2026-03-04 07:57:02	1	21\t2026-03-04 07:57:02\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
123	4	2026-03-04 08:02:03	1	4\t2026-03-04 08:02:03\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
124	4	2026-03-04 08:02:05	1	4\t2026-03-04 08:02:05\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
125	4	2026-03-04 08:02:08	1	4\t2026-03-04 08:02:08\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
126	2	2026-03-04 08:02:14	1	2\t2026-03-04 08:02:14\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
127	2	2026-03-04 08:02:16	1	2\t2026-03-04 08:02:16\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
128	14	2026-03-04 08:03:25	1	14\t2026-03-04 08:03:25\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
129	24	2026-03-04 08:04:36	1	24\t2026-03-04 08:04:36\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
130	11	2026-03-04 08:06:10	1	11\t2026-03-04 08:06:10\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
131	11	2026-03-04 08:06:13	1	11\t2026-03-04 08:06:13\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
132	7	2026-03-04 08:18:36	1	7\t2026-03-04 08:18:36\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
133	22	2026-03-04 08:20:11	1	22\t2026-03-04 08:20:11\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
134	15	2026-03-04 08:20:23	1	15\t2026-03-04 08:20:23\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
135	25	2026-03-04 08:21:36	1	25\t2026-03-04 08:21:36\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
136	9	2026-03-04 09:42:29	1	9\t2026-03-04 09:42:29\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
137	32	2026-03-04 15:00:39	1	32\t2026-03-04 15:00:39\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
138	4	2026-03-04 15:01:03	1	4\t2026-03-04 15:01:03\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
139	4	2026-03-04 15:01:05	1	4\t2026-03-04 15:01:05\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
140	4	2026-03-04 15:01:07	1	4\t2026-03-04 15:01:07\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
141	4	2026-03-04 15:01:09	1	4\t2026-03-04 15:01:09\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
142	4	2026-03-04 15:01:12	1	4\t2026-03-04 15:01:12\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
143	24	2026-03-04 15:01:58	1	24\t2026-03-04 15:01:58\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
144	24	2026-03-04 15:02:00	1	24\t2026-03-04 15:02:00\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
145	24	2026-03-04 15:02:02	1	24\t2026-03-04 15:02:02\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
146	23	2026-03-04 15:02:24	1	23\t2026-03-04 15:02:24\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
147	3	2026-03-04 15:02:43	1	3\t2026-03-04 15:02:43\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
148	10	2026-03-04 15:05:11	1	10\t2026-03-04 15:05:11\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
149	6	2026-03-04 15:14:07	1	6\t2026-03-04 15:14:07\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
150	6	2026-03-04 15:14:11	1	6\t2026-03-04 15:14:11\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
151	21	2026-03-04 15:15:14	1	21\t2026-03-04 15:15:14\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
152	10	2026-03-04 15:15:26	1	10\t2026-03-04 15:15:26\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
153	2	2026-03-04 15:17:48	1	2\t2026-03-04 15:17:48\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
154	2	2026-03-04 15:17:52	1	2\t2026-03-04 15:17:52\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
155	5	2026-03-04 15:19:22	1	5\t2026-03-04 15:19:22\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
156	5	2026-03-04 15:20:13	1	5\t2026-03-04 15:20:13\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
157	11	2026-03-04 15:24:15	1	11\t2026-03-04 15:24:15\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
158	11	2026-03-04 15:24:25	1	11\t2026-03-04 15:24:25\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
159	11	2026-03-04 15:24:28	1	11\t2026-03-04 15:24:28\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
160	11	2026-03-04 15:24:30	1	11\t2026-03-04 15:24:30\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
161	11	2026-03-04 15:24:32	1	11\t2026-03-04 15:24:32\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
162	11	2026-03-04 15:24:35	1	11\t2026-03-04 15:24:35\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
163	10	2026-03-04 15:24:43	1	10\t2026-03-04 15:24:43\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
164	10	2026-03-04 15:24:49	1	10\t2026-03-04 15:24:49\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
165	12	2026-03-04 15:44:42	1	12\t2026-03-04 15:44:42\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
166	12	2026-03-04 15:44:44	1	12\t2026-03-04 15:44:44\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
167	12	2026-03-04 15:44:46	1	12\t2026-03-04 15:44:46\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
168	12	2026-03-04 15:44:48	1	12\t2026-03-04 15:44:48\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
169	7	2026-03-04 15:50:31	1	7\t2026-03-04 15:50:31\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
170	15	2026-03-04 15:51:14	1	15\t2026-03-04 15:51:14\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
171	22	2026-03-04 15:51:21	1	22\t2026-03-04 15:51:21\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
172	22	2026-03-04 15:51:24	1	22\t2026-03-04 15:51:24\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
173	30	2026-03-04 15:52:39	1	30\t2026-03-04 15:52:39\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
174	1	2026-03-04 16:07:56	1	1\t2026-03-04 16:07:56\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
175	1	2026-03-04 16:08:02	1	1\t2026-03-04 16:08:02\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
176	25	2026-03-04 16:08:12	1	25\t2026-03-04 16:08:12\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
177	14	2026-03-04 16:08:51	1	14\t2026-03-04 16:08:51\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
178	9	2026-03-04 16:23:45	1	9\t2026-03-04 16:23:45\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
179	28	2026-03-05 06:41:42	1	28\t2026-03-05 06:41:42\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
180	29	2026-03-05 07:11:00	1	29\t2026-03-05 07:11:00\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
181	29	2026-03-05 07:11:06	1	29\t2026-03-05 07:11:06\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
182	29	2026-03-05 07:11:15	1	29\t2026-03-05 07:11:15\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
183	19	2026-03-05 07:16:29	1	19\t2026-03-05 07:16:29\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
184	17	2026-03-05 07:21:46	1	17\t2026-03-05 07:21:46\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
185	27	2026-03-05 07:36:16	1	27\t2026-03-05 07:36:16\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
186	27	2026-03-05 07:36:41	1	27\t2026-03-05 07:36:41\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
187	12	2026-03-05 07:53:30	1	12\t2026-03-05 07:53:30\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
188	12	2026-03-05 07:53:32	1	12\t2026-03-05 07:53:32\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
189	4	2026-03-05 07:57:30	1	4\t2026-03-05 07:57:30\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
190	4	2026-03-05 07:57:33	1	4\t2026-03-05 07:57:33\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
191	4	2026-03-05 07:57:35	1	4\t2026-03-05 07:57:35\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
192	26	2026-03-05 07:59:46	1	26\t2026-03-05 07:59:46\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
193	16	2026-03-05 08:07:47	1	16\t2026-03-05 08:07:47\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
194	6	2026-03-05 09:11:18	1	6\t2026-03-05 09:11:18\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
195	26	2026-03-05 15:15:59	1	26\t2026-03-05 15:15:59\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
196	12	2026-03-05 15:25:50	1	12\t2026-03-05 15:25:50\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
197	12	2026-03-05 15:25:52	1	12\t2026-03-05 15:25:52\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
198	12	2026-03-05 15:25:54	1	12\t2026-03-05 15:25:54\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
199	12	2026-03-05 15:25:57	1	12\t2026-03-05 15:25:57\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
200	16	2026-03-05 15:28:34	1	16\t2026-03-05 15:28:34\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
201	26	2026-03-05 15:30:58	1	26\t2026-03-05 15:30:58\t1\t4\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	4
202	17	2026-03-05 15:34:27	1	17\t2026-03-05 15:34:27\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
203	27	2026-03-05 16:47:52	1	27\t2026-03-05 16:47:52\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
204	27	2026-03-05 16:48:01	1	27\t2026-03-05 16:48:01\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
205	26	2026-03-05 17:17:24	1	26\t2026-03-05 17:17:24\t1\t5\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	5
206	29	2026-03-05 20:12:13	1	29\t2026-03-05 20:12:13\t1\t5\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	5
207	30	2026-03-06 06:37:22	1	30\t2026-03-06 06:37:22\t1\t5\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	5
208	30	2026-03-06 06:37:31	1	30\t2026-03-06 06:37:31\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
209	28	2026-03-06 07:06:21	1	28\t2026-03-06 07:06:21\t1\t1\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	1
210	19	2026-03-06 07:06:38	1	19\t2026-03-06 07:06:38\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
211	3	2026-03-06 07:16:03	1	3\t2026-03-06 07:16:03\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
212	17	2026-03-06 07:28:06	1	17\t2026-03-06 07:28:06\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
213	27	2026-03-06 07:40:18	1	27\t2026-03-06 07:40:18\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
214	32	2026-03-06 07:45:07	1	32\t2026-03-06 07:45:07\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
215	21	2026-03-06 07:46:23	1	21\t2026-03-06 07:46:23\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
216	10	2026-03-06 07:50:32	1	10\t2026-03-06 07:50:32\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
217	10	2026-03-06 07:50:37	1	10\t2026-03-06 07:50:37\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
218	4	2026-03-06 07:52:10	1	4\t2026-03-06 07:52:10\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
219	4	2026-03-06 07:52:12	1	4\t2026-03-06 07:52:12\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
220	4	2026-03-06 07:52:14	1	4\t2026-03-06 07:52:14\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
221	5	2026-03-06 07:53:01	1	5\t2026-03-06 07:53:01\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
222	5	2026-03-06 07:53:04	1	5\t2026-03-06 07:53:04\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
223	22	2026-03-06 07:57:12	1	22\t2026-03-06 07:57:12\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
224	15	2026-03-06 07:57:18	1	15\t2026-03-06 07:57:18\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
225	1	2026-03-06 07:57:28	1	1\t2026-03-06 07:57:28\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
226	1	2026-03-06 07:57:30	1	1\t2026-03-06 07:57:30\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
227	12	2026-03-06 07:57:33	1	12\t2026-03-06 07:57:33\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
228	12	2026-03-06 07:57:35	1	12\t2026-03-06 07:57:35\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
229	12	2026-03-06 07:57:39	1	12\t2026-03-06 07:57:39\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
230	12	2026-03-06 07:57:42	1	12\t2026-03-06 07:57:42\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
231	2	2026-03-06 08:00:34	1	2\t2026-03-06 08:00:34\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
232	2	2026-03-06 08:00:40	1	2\t2026-03-06 08:00:40\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
233	6	2026-03-06 08:01:42	1	6\t2026-03-06 08:01:42\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
234	24	2026-03-06 08:03:30	1	24\t2026-03-06 08:03:30\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
235	24	2026-03-06 08:03:33	1	24\t2026-03-06 08:03:33\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
236	11	2026-03-06 08:07:34	1	11\t2026-03-06 08:07:34\t1\t0\t1\t0	2026-04-15 03:11:42	2026-04-15 03:11:42	0
237	11	2026-03-06 08:07:36	1	11\t2026-03-06 08:07:36\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
238	11	2026-03-06 08:07:38	1	11\t2026-03-06 08:07:38\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
239	11	2026-03-06 08:07:41	1	11\t2026-03-06 08:07:41\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
240	16	2026-03-06 08:10:48	1	16\t2026-03-06 08:10:48\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
241	14	2026-03-06 08:13:00	1	14\t2026-03-06 08:13:00\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
242	25	2026-03-06 08:27:14	1	25\t2026-03-06 08:27:14\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
243	13	2026-03-06 08:30:23	1	13\t2026-03-06 08:30:23\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
244	20	2026-03-06 08:34:11	1	20\t2026-03-06 08:34:11\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
245	9	2026-03-06 08:45:35	1	9\t2026-03-06 08:45:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
246	7	2026-03-06 08:56:55	1	7\t2026-03-06 08:56:55\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
247	31	2026-03-06 09:06:07	1	31\t2026-03-06 09:06:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
248	21	2026-03-06 15:33:10	1	21\t2026-03-06 15:33:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
249	10	2026-03-06 15:35:30	1	10\t2026-03-06 15:35:30\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
250	10	2026-03-06 15:35:36	1	10\t2026-03-06 15:35:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
251	15	2026-03-06 15:38:04	1	15\t2026-03-06 15:38:04\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
252	24	2026-03-06 15:38:08	1	24\t2026-03-06 15:38:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
253	24	2026-03-06 15:38:10	1	24\t2026-03-06 15:38:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
254	11	2026-03-06 15:44:07	1	11\t2026-03-06 15:44:07\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
255	11	2026-03-06 15:44:09	1	11\t2026-03-06 15:44:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
256	11	2026-03-06 15:44:12	1	11\t2026-03-06 15:44:12\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
257	11	2026-03-06 15:44:14	1	11\t2026-03-06 15:44:14\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
258	11	2026-03-06 15:44:17	1	11\t2026-03-06 15:44:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
259	11	2026-03-06 15:44:19	1	11\t2026-03-06 15:44:19\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
260	11	2026-03-06 15:44:21	1	11\t2026-03-06 15:44:21\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
261	4	2026-03-06 15:47:40	1	4\t2026-03-06 15:47:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
262	4	2026-03-06 15:47:42	1	4\t2026-03-06 15:47:42\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
263	4	2026-03-06 15:47:44	1	4\t2026-03-06 15:47:44\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
264	9	2026-03-06 15:49:18	1	9\t2026-03-06 15:49:18\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
265	32	2026-03-06 15:52:47	1	32\t2026-03-06 15:52:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
266	12	2026-03-06 15:58:50	1	12\t2026-03-06 15:58:50\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
267	12	2026-03-06 15:58:55	1	12\t2026-03-06 15:58:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
268	12	2026-03-06 15:58:57	1	12\t2026-03-06 15:58:57\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
269	12	2026-03-06 15:58:59	1	12\t2026-03-06 15:58:59\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
270	1	2026-03-06 16:04:00	1	1\t2026-03-06 16:04:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
271	1	2026-03-06 16:04:06	1	1\t2026-03-06 16:04:06\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
272	2	2026-03-06 16:05:29	1	2\t2026-03-06 16:05:29\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
273	2	2026-03-06 16:05:32	1	2\t2026-03-06 16:05:32\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
274	5	2026-03-06 16:07:16	1	5\t2026-03-06 16:07:16\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
275	5	2026-03-06 16:07:21	1	5\t2026-03-06 16:07:21\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
276	25	2026-03-06 16:12:04	1	25\t2026-03-06 16:12:04\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
277	3	2026-03-06 16:14:51	1	3\t2026-03-06 16:14:51\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
278	6	2026-03-06 16:24:56	1	6\t2026-03-06 16:24:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
279	6	2026-03-06 16:25:00	1	6\t2026-03-06 16:25:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
280	14	2026-03-06 16:33:19	1	14\t2026-03-06 16:33:19\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
281	22	2026-03-06 16:35:57	1	22\t2026-03-06 16:35:57\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
282	16	2026-03-06 16:37:50	1	16\t2026-03-06 16:37:50\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
283	30	2026-03-06 16:39:02	1	30\t2026-03-06 16:39:02\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
284	13	2026-03-06 16:48:56	1	13\t2026-03-06 16:48:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
285	13	2026-03-06 16:49:00	1	13\t2026-03-06 16:49:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
286	31	2026-03-06 17:02:47	1	31\t2026-03-06 17:02:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
287	7	2026-03-06 17:30:03	1	7\t2026-03-06 17:30:03\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
288	19	2026-03-07 07:01:36	1	19\t2026-03-07 07:01:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
289	4	2026-03-07 10:46:13	1	4\t2026-03-07 10:46:13\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
290	4	2026-03-07 10:46:16	1	4\t2026-03-07 10:46:16\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
291	4	2026-03-07 10:46:18	1	4\t2026-03-07 10:46:18\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
292	4	2026-03-07 10:46:27	1	4\t2026-03-07 10:46:27\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
293	32	2026-03-07 10:46:41	1	32\t2026-03-07 10:46:41\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
294	32	2026-03-07 10:46:46	1	32\t2026-03-07 10:46:46\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
295	32	2026-03-07 10:46:51	1	32\t2026-03-07 10:46:51\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
296	4	2026-03-07 16:54:23	1	4\t2026-03-07 16:54:23\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
297	4	2026-03-07 16:54:47	1	4\t2026-03-07 16:54:47\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
298	4	2026-03-07 16:54:53	1	4\t2026-03-07 16:54:53\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
299	4	2026-03-07 16:55:19	1	4\t2026-03-07 16:55:19\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
300	4	2026-03-07 16:55:25	1	4\t2026-03-07 16:55:25\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
301	4	2026-03-07 16:55:50	1	4\t2026-03-07 16:55:50\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
302	32	2026-03-07 16:56:06	1	32\t2026-03-07 16:56:06\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
303	32	2026-03-07 16:56:11	1	32\t2026-03-07 16:56:11\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
304	32	2026-03-07 16:56:17	1	32\t2026-03-07 16:56:17\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
305	28	2026-03-07 18:55:49	1	28\t2026-03-07 18:55:49\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
306	28	2026-03-08 06:28:29	1	28\t2026-03-08 06:28:29\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
307	28	2026-03-08 06:46:12	1	28\t2026-03-08 06:46:12\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
308	30	2026-03-09 06:31:17	1	30\t2026-03-09 06:31:17\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
309	10	2026-03-09 06:42:52	1	10\t2026-03-09 06:42:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
310	10	2026-03-09 06:43:00	1	10\t2026-03-09 06:43:00\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
311	17	2026-03-09 06:59:15	1	17\t2026-03-09 06:59:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
312	28	2026-03-09 07:10:18	1	28\t2026-03-09 07:10:18\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
313	19	2026-03-09 07:14:24	1	19\t2026-03-09 07:14:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
314	26	2026-03-09 07:26:12	1	26\t2026-03-09 07:26:12\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
315	3	2026-03-09 07:33:33	1	3\t2026-03-09 07:33:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
316	27	2026-03-09 07:42:07	1	27\t2026-03-09 07:42:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
317	27	2026-03-09 07:42:09	1	27\t2026-03-09 07:42:09\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
318	20	2026-03-09 07:44:32	1	20\t2026-03-09 07:44:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
319	6	2026-03-09 07:45:07	1	6\t2026-03-09 07:45:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
320	6	2026-03-09 07:45:13	1	6\t2026-03-09 07:45:13\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
321	8	2026-03-09 07:48:36	1	8\t2026-03-09 07:48:36\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
322	8	2026-03-09 07:48:40	1	8\t2026-03-09 07:48:40\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
323	1	2026-03-09 07:48:51	1	1\t2026-03-09 07:48:51\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
324	1	2026-03-09 07:49:04	1	1\t2026-03-09 07:49:04\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
325	32	2026-03-09 07:51:01	1	32\t2026-03-09 07:51:01\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
326	5	2026-03-09 07:53:36	1	5\t2026-03-09 07:53:36\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
327	4	2026-03-09 07:55:09	1	4\t2026-03-09 07:55:09\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
328	4	2026-03-09 07:55:11	1	4\t2026-03-09 07:55:11\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
329	4	2026-03-09 07:55:14	1	4\t2026-03-09 07:55:14\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
330	11	2026-03-09 07:55:53	1	11\t2026-03-09 07:55:53\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
331	11	2026-03-09 07:56:02	1	11\t2026-03-09 07:56:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
332	14	2026-03-09 07:56:24	1	14\t2026-03-09 07:56:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
333	2	2026-03-09 07:58:56	1	2\t2026-03-09 07:58:56\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
334	2	2026-03-09 07:59:02	1	2\t2026-03-09 07:59:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
335	16	2026-03-09 07:59:40	1	16\t2026-03-09 07:59:40\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
336	7	2026-03-09 08:00:24	1	7\t2026-03-09 08:00:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
337	25	2026-03-09 08:01:24	1	25\t2026-03-09 08:01:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
338	24	2026-03-09 08:02:52	1	24\t2026-03-09 08:02:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
339	24	2026-03-09 08:02:57	1	24\t2026-03-09 08:02:57\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
340	22	2026-03-09 08:05:27	1	22\t2026-03-09 08:05:27\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
341	22	2026-03-09 08:05:29	1	22\t2026-03-09 08:05:29\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
342	15	2026-03-09 08:05:36	1	15\t2026-03-09 08:05:36\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
343	12	2026-03-09 08:06:37	1	12\t2026-03-09 08:06:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
344	12	2026-03-09 08:06:40	1	12\t2026-03-09 08:06:40\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
345	12	2026-03-09 08:06:42	1	12\t2026-03-09 08:06:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
346	12	2026-03-09 08:06:45	1	12\t2026-03-09 08:06:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
347	12	2026-03-09 08:06:47	1	12\t2026-03-09 08:06:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
348	12	2026-03-09 08:06:49	1	12\t2026-03-09 08:06:49\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
349	13	2026-03-09 08:26:39	1	13\t2026-03-09 08:26:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
350	31	2026-03-09 08:26:46	1	31\t2026-03-09 08:26:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
351	9	2026-03-09 08:47:07	1	9\t2026-03-09 08:47:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
352	11	2026-03-09 15:08:59	1	11\t2026-03-09 15:08:59\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
353	11	2026-03-09 15:09:01	1	11\t2026-03-09 15:09:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
354	11	2026-03-09 15:09:04	1	11\t2026-03-09 15:09:04\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
355	11	2026-03-09 15:09:06	1	11\t2026-03-09 15:09:06\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
356	11	2026-03-09 15:09:08	1	11\t2026-03-09 15:09:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
357	11	2026-03-09 15:09:10	1	11\t2026-03-09 15:09:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
358	10	2026-03-09 15:09:17	1	10\t2026-03-09 15:09:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
359	10	2026-03-09 15:09:22	1	10\t2026-03-09 15:09:22\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
360	7	2026-03-09 15:10:13	1	7\t2026-03-09 15:10:13\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
361	14	2026-03-09 15:17:55	1	14\t2026-03-09 15:17:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
362	6	2026-03-09 15:20:34	1	6\t2026-03-09 15:20:34\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
363	27	2026-03-09 15:21:35	1	27\t2026-03-09 15:21:35\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
364	27	2026-03-09 15:21:37	1	27\t2026-03-09 15:21:37\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
365	8	2026-03-09 15:26:33	1	8\t2026-03-09 15:26:33\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
366	15	2026-03-09 15:27:30	1	15\t2026-03-09 15:27:30\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
367	22	2026-03-09 15:27:33	1	22\t2026-03-09 15:27:33\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
368	16	2026-03-09 15:27:41	1	16\t2026-03-09 15:27:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
369	5	2026-03-09 15:28:17	1	5\t2026-03-09 15:28:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
370	5	2026-03-09 15:28:20	1	5\t2026-03-09 15:28:20\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
371	2	2026-03-09 15:32:18	1	2\t2026-03-09 15:32:18\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
372	2	2026-03-09 15:33:05	1	2\t2026-03-09 15:33:05\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
373	26	2026-03-09 15:34:44	1	26\t2026-03-09 15:34:44\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
374	26	2026-03-09 15:34:54	1	26\t2026-03-09 15:34:54\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
375	31	2026-03-09 15:35:14	1	31\t2026-03-09 15:35:14\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
376	13	2026-03-09 15:35:22	1	13\t2026-03-09 15:35:22\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
377	1	2026-03-09 15:40:01	1	1\t2026-03-09 15:40:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
378	1	2026-03-09 15:40:11	1	1\t2026-03-09 15:40:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
379	1	2026-03-09 15:40:24	1	1\t2026-03-09 15:40:24\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
380	30	2026-03-09 15:42:39	1	30\t2026-03-09 15:42:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
381	17	2026-03-09 16:17:31	1	17\t2026-03-09 16:17:31\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
382	20	2026-03-09 16:17:37	1	20\t2026-03-09 16:17:37\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
383	24	2026-03-09 16:27:40	1	24\t2026-03-09 16:27:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
384	24	2026-03-09 16:27:46	1	24\t2026-03-09 16:27:46\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
385	3	2026-03-09 16:28:05	1	3\t2026-03-09 16:28:05\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
386	25	2026-03-09 16:31:16	1	25\t2026-03-09 16:31:16\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
387	12	2026-03-09 16:34:03	1	12\t2026-03-09 16:34:03\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
388	12	2026-03-09 16:34:06	1	12\t2026-03-09 16:34:06\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
389	12	2026-03-09 16:34:08	1	12\t2026-03-09 16:34:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
390	12	2026-03-09 16:34:12	1	12\t2026-03-09 16:34:12\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
391	4	2026-03-09 16:35:50	1	4\t2026-03-09 16:35:50\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
392	4	2026-03-09 16:35:53	1	4\t2026-03-09 16:35:53\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
393	4	2026-03-09 16:35:55	1	4\t2026-03-09 16:35:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
394	4	2026-03-09 16:35:59	1	4\t2026-03-09 16:35:59\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
395	9	2026-03-09 16:46:21	1	9\t2026-03-09 16:46:21\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
396	20	2026-03-09 17:12:22	1	20\t2026-03-09 17:12:22\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
397	26	2026-03-09 17:39:01	1	26\t2026-03-09 17:39:01\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
398	28	2026-03-10 06:43:30	1	28\t2026-03-10 06:43:30\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
399	29	2026-03-10 06:59:33	1	29\t2026-03-10 06:59:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
400	19	2026-03-10 07:12:26	1	19\t2026-03-10 07:12:26\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
401	17	2026-03-10 07:35:02	1	17\t2026-03-10 07:35:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
402	32	2026-03-10 07:44:34	1	32\t2026-03-10 07:44:34\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
403	30	2026-03-10 07:55:37	1	30\t2026-03-10 07:55:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
404	24	2026-03-10 08:05:33	1	24\t2026-03-10 08:05:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
405	24	2026-03-10 08:05:35	1	24\t2026-03-10 08:05:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
406	6	2026-03-10 08:41:23	1	6\t2026-03-10 08:41:23\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
407	30	2026-03-10 14:49:58	1	30\t2026-03-10 14:49:58\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
408	32	2026-03-10 15:31:13	1	32\t2026-03-10 15:31:13\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
409	24	2026-03-10 15:48:55	1	24\t2026-03-10 15:48:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
410	24	2026-03-10 15:48:57	1	24\t2026-03-10 15:48:57\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
411	21	2026-03-11 07:01:47	1	21\t2026-03-11 07:01:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
412	19	2026-03-11 07:10:17	1	19\t2026-03-11 07:10:17\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
413	17	2026-03-11 07:11:15	1	17\t2026-03-11 07:11:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
414	18	2026-03-11 07:16:09	1	18\t2026-03-11 07:16:09\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
415	28	2026-03-11 07:23:01	1	28\t2026-03-11 07:23:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
416	1	2026-03-11 07:47:03	1	1\t2026-03-11 07:47:03\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
417	1	2026-03-11 07:47:06	1	1\t2026-03-11 07:47:06\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
418	29	2026-03-11 07:50:18	1	29\t2026-03-11 07:50:18\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
419	12	2026-03-11 07:53:16	1	12\t2026-03-11 07:53:16\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
420	12	2026-03-11 07:53:22	1	12\t2026-03-11 07:53:22\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
421	12	2026-03-11 07:53:25	1	12\t2026-03-11 07:53:25\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
422	12	2026-03-11 07:53:27	1	12\t2026-03-11 07:53:27\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
423	30	2026-03-11 08:02:50	1	30\t2026-03-11 08:02:50\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
424	21	2026-03-11 15:01:23	1	21\t2026-03-11 15:01:23\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
425	18	2026-03-11 15:23:40	1	18\t2026-03-11 15:23:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
426	17	2026-03-11 15:28:05	1	17\t2026-03-11 15:28:05\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
427	29	2026-03-11 15:51:47	1	29\t2026-03-11 15:51:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
428	1	2026-03-11 16:12:47	1	1\t2026-03-11 16:12:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
429	1	2026-03-11 16:12:52	1	1\t2026-03-11 16:12:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
430	12	2026-03-11 17:25:20	1	12\t2026-03-11 17:25:20\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
431	12	2026-03-11 17:25:22	1	12\t2026-03-11 17:25:22\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
432	12	2026-03-11 17:25:25	1	12\t2026-03-11 17:25:25\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
433	12	2026-03-11 17:25:27	1	12\t2026-03-11 17:25:27\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
434	12	2026-03-11 17:25:29	1	12\t2026-03-11 17:25:29\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
435	10	2026-03-12 06:36:34	1	10\t2026-03-12 06:36:34\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
436	10	2026-03-12 06:36:39	1	10\t2026-03-12 06:36:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
437	9	2026-03-12 06:40:32	1	9\t2026-03-12 06:40:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
438	28	2026-03-12 06:50:50	1	28\t2026-03-12 06:50:50\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
439	19	2026-03-12 06:59:45	1	19\t2026-03-12 06:59:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
440	18	2026-03-12 07:07:49	1	18\t2026-03-12 07:07:49\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
441	26	2026-03-12 07:11:12	1	26\t2026-03-12 07:11:12\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
442	3	2026-03-12 07:24:46	1	3\t2026-03-12 07:24:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
443	3	2026-03-12 07:24:52	1	3\t2026-03-12 07:24:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
444	8	2026-03-12 07:34:07	1	8\t2026-03-12 07:34:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
445	8	2026-03-12 07:34:12	1	8\t2026-03-12 07:34:12\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
446	23	2026-03-12 07:35:13	1	23\t2026-03-12 07:35:13\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
447	6	2026-03-12 07:36:44	1	6\t2026-03-12 07:36:44\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
448	6	2026-03-12 07:36:48	1	6\t2026-03-12 07:36:48\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
449	11	2026-03-12 07:52:16	1	11\t2026-03-12 07:52:16\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
450	11	2026-03-12 07:52:18	1	11\t2026-03-12 07:52:18\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
451	11	2026-03-12 07:52:22	1	11\t2026-03-12 07:52:22\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
452	11	2026-03-12 07:52:24	1	11\t2026-03-12 07:52:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
453	11	2026-03-12 07:52:27	1	11\t2026-03-12 07:52:27\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
454	22	2026-03-12 07:55:31	1	22\t2026-03-12 07:55:31\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
455	15	2026-03-12 07:55:42	1	15\t2026-03-12 07:55:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
456	4	2026-03-12 07:57:45	1	4\t2026-03-12 07:57:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
457	4	2026-03-12 07:57:47	1	4\t2026-03-12 07:57:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
458	4	2026-03-12 07:57:49	1	4\t2026-03-12 07:57:49\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
459	4	2026-03-12 07:57:51	1	4\t2026-03-12 07:57:51\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
460	5	2026-03-12 07:59:52	1	5\t2026-03-12 07:59:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
461	5	2026-03-12 07:59:56	1	5\t2026-03-12 07:59:56\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
462	27	2026-03-12 08:01:28	1	27\t2026-03-12 08:01:28\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
463	2	2026-03-12 08:03:45	1	2\t2026-03-12 08:03:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
464	2	2026-03-12 08:03:48	1	2\t2026-03-12 08:03:48\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
465	20	2026-03-12 08:07:04	1	20\t2026-03-12 08:07:04\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
466	16	2026-03-12 08:09:18	1	16\t2026-03-12 08:09:18\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
467	14	2026-03-12 08:17:37	1	14\t2026-03-12 08:17:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
468	14	2026-03-12 08:17:39	1	14\t2026-03-12 08:17:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
469	7	2026-03-12 08:21:30	1	7\t2026-03-12 08:21:30\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
470	21	2026-03-12 08:22:20	1	21\t2026-03-12 08:22:20\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
471	31	2026-03-12 08:37:48	1	31\t2026-03-12 08:37:48\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
472	31	2026-03-12 08:37:50	1	31\t2026-03-12 08:37:50\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
473	13	2026-03-12 08:41:37	1	13\t2026-03-12 08:41:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
474	3	2026-03-12 15:15:25	1	3\t2026-03-12 15:15:25\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
475	21	2026-03-12 15:15:33	1	21\t2026-03-12 15:15:33\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
476	10	2026-03-12 15:16:18	1	10\t2026-03-12 15:16:18\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
477	10	2026-03-12 15:16:22	1	10\t2026-03-12 15:16:22\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
478	26	2026-03-12 15:16:36	1	26\t2026-03-12 15:16:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
479	26	2026-03-12 15:16:50	1	26\t2026-03-12 15:16:50\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
480	27	2026-03-12 15:17:09	1	27\t2026-03-12 15:17:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
481	27	2026-03-12 15:17:11	1	27\t2026-03-12 15:17:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
482	11	2026-03-12 15:21:30	1	11\t2026-03-12 15:21:30\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
483	11	2026-03-12 15:21:32	1	11\t2026-03-12 15:21:32\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
484	11	2026-03-12 15:21:34	1	11\t2026-03-12 15:21:34\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
485	11	2026-03-12 15:21:36	1	11\t2026-03-12 15:21:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
486	11	2026-03-12 15:21:39	1	11\t2026-03-12 15:21:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
487	11	2026-03-12 15:21:41	1	11\t2026-03-12 15:21:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
488	6	2026-03-12 15:21:47	1	6\t2026-03-12 15:21:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
489	6	2026-03-12 15:21:52	1	6\t2026-03-12 15:21:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
490	8	2026-03-12 15:27:11	1	8\t2026-03-12 15:27:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
491	2	2026-03-12 15:35:40	1	2\t2026-03-12 15:35:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
492	2	2026-03-12 15:35:43	1	2\t2026-03-12 15:35:43\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
493	7	2026-03-12 15:37:36	1	7\t2026-03-12 15:37:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
494	15	2026-03-12 15:37:41	1	15\t2026-03-12 15:37:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
495	16	2026-03-12 15:37:45	1	16\t2026-03-12 15:37:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
496	22	2026-03-12 15:37:55	1	22\t2026-03-12 15:37:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
497	5	2026-03-12 15:38:05	1	5\t2026-03-12 15:38:05\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
498	5	2026-03-12 15:38:10	1	5\t2026-03-12 15:38:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
499	21	2026-03-12 15:38:23	1	21\t2026-03-12 15:38:23\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
500	23	2026-03-12 15:43:09	1	23\t2026-03-12 15:43:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
501	9	2026-03-12 16:08:40	1	9\t2026-03-12 16:08:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
502	32	2026-03-12 16:16:01	1	32\t2026-03-12 16:16:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
503	4	2026-03-12 16:16:17	1	4\t2026-03-12 16:16:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
504	4	2026-03-12 16:16:19	1	4\t2026-03-12 16:16:19\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
505	4	2026-03-12 16:16:21	1	4\t2026-03-12 16:16:21\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
506	4	2026-03-12 16:16:23	1	4\t2026-03-12 16:16:23\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
507	18	2026-03-12 16:16:39	1	18\t2026-03-12 16:16:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
508	20	2026-03-12 17:01:14	1	20\t2026-03-12 17:01:14\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
509	14	2026-03-12 17:19:09	1	14\t2026-03-12 17:19:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
510	13	2026-03-12 17:43:15	1	13\t2026-03-12 17:43:15\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
511	31	2026-03-12 18:26:17	1	31\t2026-03-12 18:26:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
512	26	2026-03-13 06:55:05	1	26\t2026-03-13 06:55:05\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
513	30	2026-03-13 07:07:11	1	30\t2026-03-13 07:07:11\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
514	19	2026-03-13 07:09:21	1	19\t2026-03-13 07:09:21\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
515	18	2026-03-13 07:11:46	1	18\t2026-03-13 07:11:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
516	28	2026-03-13 07:15:36	1	28\t2026-03-13 07:15:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
517	6	2026-03-13 07:34:15	1	6\t2026-03-13 07:34:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
518	6	2026-03-13 07:34:21	1	6\t2026-03-13 07:34:21\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
519	8	2026-03-13 07:37:47	1	8\t2026-03-13 07:37:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
520	3	2026-03-13 07:37:59	1	3\t2026-03-13 07:37:59\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
521	23	2026-03-13 07:46:21	1	23\t2026-03-13 07:46:21\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
522	21	2026-03-13 07:47:45	1	21\t2026-03-13 07:47:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
523	1	2026-03-13 07:55:07	1	1\t2026-03-13 07:55:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
524	1	2026-03-13 07:55:12	1	1\t2026-03-13 07:55:12\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
525	11	2026-03-13 08:00:15	1	11\t2026-03-13 08:00:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
526	11	2026-03-13 08:00:17	1	11\t2026-03-13 08:00:17\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
527	11	2026-03-13 08:00:20	1	11\t2026-03-13 08:00:20\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
528	11	2026-03-13 08:00:22	1	11\t2026-03-13 08:00:22\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
529	11	2026-03-13 08:00:24	1	11\t2026-03-13 08:00:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
530	11	2026-03-13 08:00:26	1	11\t2026-03-13 08:00:26\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
531	20	2026-03-13 08:01:01	1	20\t2026-03-13 08:01:01\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
532	4	2026-03-13 08:02:32	1	4\t2026-03-13 08:02:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
533	4	2026-03-13 08:02:35	1	4\t2026-03-13 08:02:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
534	4	2026-03-13 08:02:37	1	4\t2026-03-13 08:02:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
535	12	2026-03-13 08:03:17	1	12\t2026-03-13 08:03:17\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
536	12	2026-03-13 08:03:20	1	12\t2026-03-13 08:03:20\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
537	12	2026-03-13 08:03:25	1	12\t2026-03-13 08:03:25\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
538	12	2026-03-13 08:03:29	1	12\t2026-03-13 08:03:29\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
539	24	2026-03-13 08:03:57	1	24\t2026-03-13 08:03:57\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
540	24	2026-03-13 08:04:00	1	24\t2026-03-13 08:04:00\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
541	16	2026-03-13 08:04:39	1	16\t2026-03-13 08:04:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
542	5	2026-03-13 08:08:04	1	5\t2026-03-13 08:08:04\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
543	5	2026-03-13 08:08:10	1	5\t2026-03-13 08:08:10\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
544	22	2026-03-13 08:08:45	1	22\t2026-03-13 08:08:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
545	22	2026-03-13 08:08:47	1	22\t2026-03-13 08:08:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
546	15	2026-03-13 08:09:03	1	15\t2026-03-13 08:09:03\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
547	25	2026-03-13 08:16:02	1	25\t2026-03-13 08:16:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
548	32	2026-03-13 08:16:25	1	32\t2026-03-13 08:16:25\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
549	14	2026-03-13 08:20:59	1	14\t2026-03-13 08:20:59\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
550	9	2026-03-13 08:23:39	1	9\t2026-03-13 08:23:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
551	7	2026-03-13 08:23:45	1	7\t2026-03-13 08:23:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
552	2	2026-03-13 08:24:22	1	2\t2026-03-13 08:24:22\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
553	31	2026-03-13 08:58:23	1	31\t2026-03-13 08:58:23\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
554	10	2026-03-13 08:58:44	1	10\t2026-03-13 08:58:44\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
555	10	2026-03-13 08:58:47	1	10\t2026-03-13 08:58:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
556	13	2026-03-13 09:22:15	1	13\t2026-03-13 09:22:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
557	27	2026-03-13 09:52:07	1	27\t2026-03-13 09:52:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
558	4	2026-03-13 15:30:56	1	4\t2026-03-13 15:30:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
559	4	2026-03-13 15:31:02	1	4\t2026-03-13 15:31:02\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
560	4	2026-03-13 15:31:04	1	4\t2026-03-13 15:31:04\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
561	4	2026-03-13 15:31:06	1	4\t2026-03-13 15:31:06\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
562	8	2026-03-13 15:32:41	1	8\t2026-03-13 15:32:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
563	8	2026-03-13 15:32:49	1	8\t2026-03-13 15:32:49\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
564	9	2026-03-13 15:33:23	1	9\t2026-03-13 15:33:23\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
565	24	2026-03-13 15:40:46	1	24\t2026-03-13 15:40:46\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
566	24	2026-03-13 15:40:49	1	24\t2026-03-13 15:40:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
567	1	2026-03-13 15:44:41	1	1\t2026-03-13 15:44:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
568	1	2026-03-13 15:44:43	1	1\t2026-03-13 15:44:43\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
569	30	2026-03-13 16:09:17	1	30\t2026-03-13 16:09:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
570	12	2026-03-13 16:17:47	1	12\t2026-03-13 16:17:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
571	12	2026-03-13 16:17:49	1	12\t2026-03-13 16:17:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
572	12	2026-03-13 16:17:52	1	12\t2026-03-13 16:17:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
573	12	2026-03-13 16:17:56	1	12\t2026-03-13 16:17:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
574	5	2026-03-13 16:20:51	1	5\t2026-03-13 16:20:51\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
575	5	2026-03-13 16:20:58	1	5\t2026-03-13 16:20:58\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
576	21	2026-03-13 16:45:09	1	21\t2026-03-13 16:45:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
577	21	2026-03-13 16:45:15	1	21\t2026-03-13 16:45:15\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
578	26	2026-03-13 16:46:25	1	26\t2026-03-13 16:46:25\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
579	15	2026-03-13 16:46:40	1	15\t2026-03-13 16:46:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
580	16	2026-03-13 16:46:47	1	16\t2026-03-13 16:46:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
581	6	2026-03-13 16:47:44	1	6\t2026-03-13 16:47:44\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
582	6	2026-03-13 16:47:49	1	6\t2026-03-13 16:47:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
583	14	2026-03-13 18:21:45	1	14\t2026-03-13 18:21:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
584	10	2026-03-13 18:43:43	1	10\t2026-03-13 18:43:43\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
585	10	2026-03-13 18:43:48	1	10\t2026-03-13 18:43:48\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
586	11	2026-03-13 18:43:51	1	11\t2026-03-13 18:43:51\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
587	11	2026-03-13 18:43:53	1	11\t2026-03-13 18:43:53\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
588	11	2026-03-13 18:43:55	1	11\t2026-03-13 18:43:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
589	11	2026-03-13 18:43:58	1	11\t2026-03-13 18:43:58\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
590	11	2026-03-13 18:44:00	1	11\t2026-03-13 18:44:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
591	11	2026-03-13 18:44:02	1	11\t2026-03-13 18:44:02\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
592	22	2026-03-13 18:44:23	1	22\t2026-03-13 18:44:23\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
593	7	2026-03-13 18:44:31	1	7\t2026-03-13 18:44:31\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
594	13	2026-03-13 18:48:45	1	13\t2026-03-13 18:48:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
595	13	2026-03-13 18:48:47	1	13\t2026-03-13 18:48:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
596	25	2026-03-13 18:48:55	1	25\t2026-03-13 18:48:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
597	31	2026-03-13 18:49:09	1	31\t2026-03-13 18:49:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
598	20	2026-03-13 18:49:37	1	20\t2026-03-13 18:49:37\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
599	27	2026-03-13 19:23:42	1	27\t2026-03-13 19:23:42\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
600	8	2026-03-13 19:42:40	1	8\t2026-03-13 19:42:40\t1\t5\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	5
601	18	2026-03-13 20:00:07	1	18\t2026-03-13 20:00:07\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
602	23	2026-03-13 21:39:10	1	23\t2026-03-13 21:39:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
603	19	2026-03-14 07:25:33	1	19\t2026-03-14 07:25:33\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
604	28	2026-03-15 06:51:31	1	28\t2026-03-15 06:51:31\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
605	19	2026-03-16 07:10:48	1	19\t2026-03-16 07:10:48\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
606	18	2026-03-16 07:26:39	1	18\t2026-03-16 07:26:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
607	28	2026-03-16 07:31:43	1	28\t2026-03-16 07:31:43\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
608	11	2026-03-16 07:54:37	1	11\t2026-03-16 07:54:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
609	11	2026-03-16 07:54:42	1	11\t2026-03-16 07:54:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
610	11	2026-03-16 07:54:44	1	11\t2026-03-16 07:54:44\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
611	11	2026-03-16 07:54:46	1	11\t2026-03-16 07:54:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
612	11	2026-03-16 07:54:50	1	11\t2026-03-16 07:54:50\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
613	11	2026-03-16 07:54:52	1	11\t2026-03-16 07:54:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
614	11	2026-03-16 07:54:58	1	11\t2026-03-16 07:54:58\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
615	11	2026-03-16 07:55:01	1	11\t2026-03-16 07:55:01\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
616	11	2026-03-16 07:55:03	1	11\t2026-03-16 07:55:03\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
617	14	2026-03-16 07:55:26	1	14\t2026-03-16 07:55:26\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
618	11	2026-03-16 07:55:32	1	11\t2026-03-16 07:55:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
619	11	2026-03-16 07:55:35	1	11\t2026-03-16 07:55:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
620	11	2026-03-16 07:55:37	1	11\t2026-03-16 07:55:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
621	11	2026-03-16 07:55:39	1	11\t2026-03-16 07:55:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
622	11	2026-03-16 07:55:42	1	11\t2026-03-16 07:55:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
623	11	2026-03-16 07:55:44	1	11\t2026-03-16 07:55:44\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
624	11	2026-03-16 07:55:46	1	11\t2026-03-16 07:55:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
625	11	2026-03-16 15:55:09	1	11\t2026-03-16 15:55:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
626	11	2026-03-16 15:55:12	1	11\t2026-03-16 15:55:12\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
627	11	2026-03-16 15:55:14	1	11\t2026-03-16 15:55:14\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
628	11	2026-03-16 15:55:17	1	11\t2026-03-16 15:55:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
629	11	2026-03-16 15:55:19	1	11\t2026-03-16 15:55:19\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
630	11	2026-03-16 15:55:21	1	11\t2026-03-16 15:55:21\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
631	11	2026-03-16 15:55:24	1	11\t2026-03-16 15:55:24\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
632	11	2026-03-16 15:55:26	1	11\t2026-03-16 15:55:26\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
633	11	2026-03-16 15:55:29	1	11\t2026-03-16 15:55:29\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
634	18	2026-03-16 15:58:45	1	18\t2026-03-16 15:58:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
635	14	2026-03-16 18:05:45	1	14\t2026-03-16 18:05:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
636	14	2026-03-16 18:05:48	1	14\t2026-03-16 18:05:48\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
637	28	2026-03-17 07:14:52	1	28\t2026-03-17 07:14:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
638	17	2026-03-17 07:15:08	1	17\t2026-03-17 07:15:08\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
639	19	2026-03-17 07:23:08	1	19\t2026-03-17 07:23:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
640	6	2026-03-17 07:40:39	1	6\t2026-03-17 07:40:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
641	6	2026-03-17 07:40:43	1	6\t2026-03-17 07:40:43\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
642	5	2026-03-17 07:59:48	1	5\t2026-03-17 07:59:48\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
643	5	2026-03-17 07:59:56	1	5\t2026-03-17 07:59:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
644	2	2026-03-17 08:14:37	1	2\t2026-03-17 08:14:37\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
645	2	2026-03-17 08:14:40	1	2\t2026-03-17 08:14:40\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
646	6	2026-03-17 15:17:41	1	6\t2026-03-17 15:17:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
647	2	2026-03-17 15:25:53	1	2\t2026-03-17 15:25:53\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
648	5	2026-03-17 15:54:26	1	5\t2026-03-17 15:54:26\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
649	5	2026-03-17 15:54:31	1	5\t2026-03-17 15:54:31\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
650	19	2026-03-18 07:19:33	1	19\t2026-03-18 07:19:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
651	28	2026-03-18 07:33:04	1	28\t2026-03-18 07:33:04\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
652	17	2026-03-18 08:03:07	1	17\t2026-03-18 08:03:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
653	28	2026-03-19 06:55:49	1	28\t2026-03-19 06:55:49\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
654	19	2026-03-19 07:13:45	1	19\t2026-03-19 07:13:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
655	18	2026-03-19 07:49:16	1	18\t2026-03-19 07:49:16\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
656	18	2026-03-19 15:54:17	1	18\t2026-03-19 15:54:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
657	28	2026-03-20 07:25:05	1	28\t2026-03-20 07:25:05\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
658	28	2026-03-20 18:49:58	1	28\t2026-03-20 18:49:58\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
659	28	2026-03-21 05:01:39	1	28\t2026-03-21 05:01:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
660	18	2026-03-21 14:35:31	1	18\t2026-03-21 14:35:31\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
661	19	2026-03-21 18:58:29	1	19\t2026-03-21 18:58:29\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
662	28	2026-03-22 17:29:58	1	28\t2026-03-22 17:29:58\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
663	19	2026-03-22 18:27:11	1	19\t2026-03-22 18:27:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
664	19	2026-03-23 07:38:42	1	19\t2026-03-23 07:38:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
665	28	2026-03-23 07:44:10	1	28\t2026-03-23 07:44:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
666	18	2026-03-23 08:09:27	1	18\t2026-03-23 08:09:27\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
667	18	2026-03-23 16:20:06	1	18\t2026-03-23 16:20:06\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
668	28	2026-03-24 07:05:46	1	28\t2026-03-24 07:05:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
669	19	2026-03-24 07:22:01	1	19\t2026-03-24 07:22:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
670	4	2026-03-25 07:14:57	1	4\t2026-03-25 07:14:57\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
671	4	2026-03-25 07:14:59	1	4\t2026-03-25 07:14:59\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
672	4	2026-03-25 07:15:02	1	4\t2026-03-25 07:15:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
673	4	2026-03-25 07:15:04	1	4\t2026-03-25 07:15:04\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
674	19	2026-03-25 07:20:45	1	19\t2026-03-25 07:20:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
675	18	2026-03-25 07:29:48	1	18\t2026-03-25 07:29:48\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
676	28	2026-03-25 07:31:09	1	28\t2026-03-25 07:31:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
677	28	2026-03-25 07:31:11	1	28\t2026-03-25 07:31:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
678	15	2026-03-25 07:52:11	1	15\t2026-03-25 07:52:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
679	15	2026-03-25 07:52:23	1	15\t2026-03-25 07:52:23\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
680	23	2026-03-25 08:07:40	1	23\t2026-03-25 08:07:40\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
681	15	2026-03-25 16:09:45	1	15\t2026-03-25 16:09:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
682	18	2026-03-25 16:11:32	1	18\t2026-03-25 16:11:32\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
683	23	2026-03-25 17:03:27	1	23\t2026-03-25 17:03:27\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
684	4	2026-03-25 18:07:58	1	4\t2026-03-25 18:07:58\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
685	4	2026-03-25 18:08:00	1	4\t2026-03-25 18:08:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
686	4	2026-03-25 18:08:02	1	4\t2026-03-25 18:08:02\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
687	4	2026-03-25 18:08:04	1	4\t2026-03-25 18:08:04\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
688	4	2026-03-25 18:08:07	1	4\t2026-03-25 18:08:07\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
689	28	2026-03-26 06:42:10	1	28\t2026-03-26 06:42:10\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
690	19	2026-03-26 07:05:11	1	19\t2026-03-26 07:05:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
691	10	2026-03-26 07:26:14	1	10\t2026-03-26 07:26:14\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
692	7	2026-03-26 07:36:58	1	7\t2026-03-26 07:36:58\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
693	22	2026-03-26 07:53:03	1	22\t2026-03-26 07:53:03\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
694	10	2026-03-26 16:01:13	1	10\t2026-03-26 16:01:13\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
695	22	2026-03-26 16:06:03	1	22\t2026-03-26 16:06:03\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
696	7	2026-03-26 16:06:10	1	7\t2026-03-26 16:06:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
697	19	2026-03-27 07:01:31	1	19\t2026-03-27 07:01:31\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
698	18	2026-03-27 07:13:47	1	18\t2026-03-27 07:13:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
699	28	2026-03-27 07:17:42	1	28\t2026-03-27 07:17:42\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
700	16	2026-03-27 07:38:50	1	16\t2026-03-27 07:38:50\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
701	31	2026-03-27 08:21:51	1	31\t2026-03-27 08:21:51\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
702	31	2026-03-27 16:32:49	1	31\t2026-03-27 16:32:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
703	16	2026-03-27 16:39:55	1	16\t2026-03-27 16:39:55\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
704	18	2026-03-27 16:43:13	1	18\t2026-03-27 16:43:13\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
705	19	2026-03-28 06:46:49	1	19\t2026-03-28 06:46:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
706	28	2026-03-29 07:08:06	1	28\t2026-03-29 07:08:06\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
707	8	2026-03-30 06:29:52	1	8\t2026-03-30 06:29:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
708	8	2026-03-30 06:29:56	1	8\t2026-03-30 06:29:56\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
709	18	2026-03-30 06:45:19	1	18\t2026-03-30 06:45:19\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
710	19	2026-03-30 07:05:08	1	19\t2026-03-30 07:05:08\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
711	28	2026-03-30 07:10:59	1	28\t2026-03-30 07:10:59\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
712	27	2026-03-30 07:11:35	1	27\t2026-03-30 07:11:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
713	27	2026-03-30 07:11:38	1	27\t2026-03-30 07:11:38\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
714	6	2026-03-30 07:11:42	1	6\t2026-03-30 07:11:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
715	6	2026-03-30 07:11:44	1	6\t2026-03-30 07:11:44\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
716	21	2026-03-30 07:13:59	1	21\t2026-03-30 07:13:59\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
717	23	2026-03-30 07:17:32	1	23\t2026-03-30 07:17:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
718	9	2026-03-30 07:18:26	1	9\t2026-03-30 07:18:26\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
719	12	2026-03-30 07:20:17	1	12\t2026-03-30 07:20:17\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
720	12	2026-03-30 07:20:21	1	12\t2026-03-30 07:20:21\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
721	12	2026-03-30 07:20:24	1	12\t2026-03-30 07:20:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
722	15	2026-03-30 07:23:16	1	15\t2026-03-30 07:23:16\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
723	22	2026-03-30 07:23:21	1	22\t2026-03-30 07:23:21\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
724	11	2026-03-30 07:25:42	1	11\t2026-03-30 07:25:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
725	11	2026-03-30 07:25:44	1	11\t2026-03-30 07:25:44\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
726	11	2026-03-30 07:25:47	1	11\t2026-03-30 07:25:47\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
727	2	2026-03-30 07:25:53	1	2\t2026-03-30 07:25:53\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
728	2	2026-03-30 07:25:56	1	2\t2026-03-30 07:25:56\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
729	32	2026-03-30 07:26:00	1	32\t2026-03-30 07:26:00\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
730	3	2026-03-30 07:28:19	1	3\t2026-03-30 07:28:19\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
731	5	2026-03-30 07:29:32	1	5\t2026-03-30 07:29:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
732	24	2026-03-30 07:29:36	1	24\t2026-03-30 07:29:36\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
733	20	2026-03-30 07:31:01	1	20\t2026-03-30 07:31:01\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
734	4	2026-03-30 07:34:35	1	4\t2026-03-30 07:34:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
735	4	2026-03-30 07:34:37	1	4\t2026-03-30 07:34:37\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
736	4	2026-03-30 07:34:42	1	4\t2026-03-30 07:34:42\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
737	7	2026-03-30 07:36:33	1	7\t2026-03-30 07:36:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
738	10	2026-03-30 07:38:14	1	10\t2026-03-30 07:38:14\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
739	26	2026-03-30 07:39:02	1	26\t2026-03-30 07:39:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
740	16	2026-03-30 07:39:15	1	16\t2026-03-30 07:39:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
741	25	2026-03-30 07:40:58	1	25\t2026-03-30 07:40:58\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
742	31	2026-03-30 08:02:20	1	31\t2026-03-30 08:02:20\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
743	13	2026-03-30 08:02:22	1	13\t2026-03-30 08:02:22\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
744	14	2026-03-30 08:02:27	1	14\t2026-03-30 08:02:27\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
745	14	2026-03-30 08:02:29	1	14\t2026-03-30 08:02:29\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
746	1	2026-03-30 08:18:46	1	1\t2026-03-30 08:18:46\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
747	1	2026-03-30 08:18:51	1	1\t2026-03-30 08:18:51\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
748	9	2026-03-30 15:15:52	1	9\t2026-03-30 15:15:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
749	23	2026-03-30 16:02:08	1	23\t2026-03-30 16:02:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
750	21	2026-03-30 16:04:28	1	21\t2026-03-30 16:04:28\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
751	26	2026-03-30 16:07:15	1	26\t2026-03-30 16:07:15\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
752	3	2026-03-30 16:12:42	1	3\t2026-03-30 16:12:42\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
753	4	2026-03-30 16:13:46	1	4\t2026-03-30 16:13:46\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
754	4	2026-03-30 16:13:49	1	4\t2026-03-30 16:13:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
755	4	2026-03-30 16:13:51	1	4\t2026-03-30 16:13:51\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
756	4	2026-03-30 16:13:54	1	4\t2026-03-30 16:13:54\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
757	4	2026-03-30 16:13:56	1	4\t2026-03-30 16:13:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
758	24	2026-03-30 16:14:35	1	24\t2026-03-30 16:14:35\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
759	24	2026-03-30 16:14:37	1	24\t2026-03-30 16:14:37\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
760	32	2026-03-30 16:17:53	1	32\t2026-03-30 16:17:53\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
761	2	2026-03-30 16:17:59	1	2\t2026-03-30 16:17:59\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
762	2	2026-03-30 16:18:01	1	2\t2026-03-30 16:18:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
763	7	2026-03-30 16:20:01	1	7\t2026-03-30 16:20:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
764	22	2026-03-30 16:20:18	1	22\t2026-03-30 16:20:18\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
765	15	2026-03-30 16:20:23	1	15\t2026-03-30 16:20:23\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
766	6	2026-03-30 16:25:52	1	6\t2026-03-30 16:25:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
767	6	2026-03-30 16:25:57	1	6\t2026-03-30 16:25:57\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
768	12	2026-03-30 16:29:24	1	12\t2026-03-30 16:29:24\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
769	12	2026-03-30 16:29:26	1	12\t2026-03-30 16:29:26\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
770	12	2026-03-30 16:29:29	1	12\t2026-03-30 16:29:29\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
771	12	2026-03-30 16:29:31	1	12\t2026-03-30 16:29:31\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
772	11	2026-03-30 16:29:39	1	11\t2026-03-30 16:29:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
773	11	2026-03-30 16:29:41	1	11\t2026-03-30 16:29:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
774	11	2026-03-30 16:29:45	1	11\t2026-03-30 16:29:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
775	11	2026-03-30 16:29:47	1	11\t2026-03-30 16:29:47\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
776	11	2026-03-30 16:29:49	1	11\t2026-03-30 16:29:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
777	11	2026-03-30 16:29:52	1	11\t2026-03-30 16:29:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
778	16	2026-03-30 16:30:18	1	16\t2026-03-30 16:30:18\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
779	16	2026-03-30 16:30:24	1	16\t2026-03-30 16:30:24\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
780	8	2026-03-30 16:30:38	1	8\t2026-03-30 16:30:38\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
781	8	2026-03-30 16:30:43	1	8\t2026-03-30 16:30:43\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
782	8	2026-03-30 16:30:54	1	8\t2026-03-30 16:30:54\t1\t4\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	4
783	5	2026-03-30 16:31:03	1	5\t2026-03-30 16:31:03\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
784	27	2026-03-30 16:37:06	1	27\t2026-03-30 16:37:06\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
785	27	2026-03-30 16:37:09	1	27\t2026-03-30 16:37:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
786	10	2026-03-30 16:38:00	1	10\t2026-03-30 16:38:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
787	1	2026-03-30 16:42:27	1	1\t2026-03-30 16:42:27\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
788	1	2026-03-30 16:42:32	1	1\t2026-03-30 16:42:32\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
789	25	2026-03-30 16:46:25	1	25\t2026-03-30 16:46:25\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
790	18	2026-03-30 16:46:34	1	18\t2026-03-30 16:46:34\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
791	13	2026-03-30 16:54:17	1	13\t2026-03-30 16:54:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
792	14	2026-03-30 17:02:03	1	14\t2026-03-30 17:02:03\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
793	31	2026-03-30 17:36:00	1	31\t2026-03-30 17:36:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
794	20	2026-03-30 17:51:23	1	20\t2026-03-30 17:51:23\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
795	9	2026-03-31 06:29:40	1	9\t2026-03-31 06:29:40\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
796	28	2026-03-31 06:34:45	1	28\t2026-03-31 06:34:45\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
797	21	2026-03-31 06:36:02	1	21\t2026-03-31 06:36:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
798	8	2026-03-31 06:40:24	1	8\t2026-03-31 06:40:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
799	18	2026-03-31 06:50:32	1	18\t2026-03-31 06:50:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
800	10	2026-03-31 06:50:53	1	10\t2026-03-31 06:50:53\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
801	19	2026-03-31 06:56:36	1	19\t2026-03-31 06:56:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
802	10	2026-03-31 06:56:52	1	10\t2026-03-31 06:56:52\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
803	1	2026-03-31 07:17:02	1	1\t2026-03-31 07:17:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
804	1	2026-03-31 07:17:07	1	1\t2026-03-31 07:17:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
805	32	2026-03-31 07:20:54	1	32\t2026-03-31 07:20:54\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
806	23	2026-03-31 07:21:18	1	23\t2026-03-31 07:21:18\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
807	14	2026-03-31 07:21:26	1	14\t2026-03-31 07:21:26\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
808	14	2026-03-31 07:21:29	1	14\t2026-03-31 07:21:29\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
809	22	2026-03-31 07:24:26	1	22\t2026-03-31 07:24:26\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
810	22	2026-03-31 07:24:29	1	22\t2026-03-31 07:24:29\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
811	15	2026-03-31 07:24:31	1	15\t2026-03-31 07:24:31\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
812	5	2026-03-31 07:27:49	1	5\t2026-03-31 07:27:49\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
813	6	2026-03-31 07:29:13	1	6\t2026-03-31 07:29:13\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
814	6	2026-03-31 07:29:16	1	6\t2026-03-31 07:29:16\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
815	4	2026-03-31 07:30:25	1	4\t2026-03-31 07:30:25\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
816	4	2026-03-31 07:30:28	1	4\t2026-03-31 07:30:28\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
817	4	2026-03-31 07:30:30	1	4\t2026-03-31 07:30:30\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
818	4	2026-03-31 07:30:33	1	4\t2026-03-31 07:30:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
819	4	2026-03-31 07:30:35	1	4\t2026-03-31 07:30:35\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
820	3	2026-03-31 07:31:24	1	3\t2026-03-31 07:31:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
821	27	2026-03-31 07:34:05	1	27\t2026-03-31 07:34:05\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
822	27	2026-03-31 07:34:08	1	27\t2026-03-31 07:34:08\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
823	31	2026-03-31 07:35:34	1	31\t2026-03-31 07:35:34\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
824	24	2026-03-31 07:36:27	1	24\t2026-03-31 07:36:27\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
825	2	2026-03-31 07:38:15	1	2\t2026-03-31 07:38:15\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
826	11	2026-03-31 07:38:33	1	11\t2026-03-31 07:38:33\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
827	11	2026-03-31 07:38:36	1	11\t2026-03-31 07:38:36\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
828	11	2026-03-31 07:38:39	1	11\t2026-03-31 07:38:39\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
829	11	2026-03-31 07:38:41	1	11\t2026-03-31 07:38:41\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
830	11	2026-03-31 07:38:43	1	11\t2026-03-31 07:38:43\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
831	26	2026-03-31 07:39:11	1	26\t2026-03-31 07:39:11\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
832	26	2026-03-31 07:39:31	1	26\t2026-03-31 07:39:31\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
833	16	2026-03-31 07:43:01	1	16\t2026-03-31 07:43:01\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
834	7	2026-03-31 07:45:01	1	7\t2026-03-31 07:45:01\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
835	12	2026-03-31 07:45:53	1	12\t2026-03-31 07:45:53\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
836	12	2026-03-31 07:45:55	1	12\t2026-03-31 07:45:55\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
837	12	2026-03-31 07:45:58	1	12\t2026-03-31 07:45:58\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
838	12	2026-03-31 07:46:00	1	12\t2026-03-31 07:46:00\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
839	25	2026-03-31 07:52:02	1	25\t2026-03-31 07:52:02\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
840	20	2026-03-31 07:55:32	1	20\t2026-03-31 07:55:32\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
841	13	2026-03-31 08:15:07	1	13\t2026-03-31 08:15:07\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
842	10	2026-03-31 16:01:24	1	10\t2026-03-31 16:01:24\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
843	10	2026-03-31 16:01:26	1	10\t2026-03-31 16:01:26\t1\t0\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	0
844	8	2026-03-31 16:03:11	1	8\t2026-03-31 16:03:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
845	5	2026-03-31 16:04:51	1	5\t2026-03-31 16:04:51\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
846	5	2026-03-31 16:04:56	1	5\t2026-03-31 16:04:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
847	23	2026-03-31 16:05:57	1	23\t2026-03-31 16:05:57\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
848	1	2026-03-31 16:07:41	1	1\t2026-03-31 16:07:41\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
849	14	2026-03-31 16:07:45	1	14\t2026-03-31 16:07:45\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
850	1	2026-03-31 16:07:48	1	1\t2026-03-31 16:07:48\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
851	14	2026-03-31 16:07:52	1	14\t2026-03-31 16:07:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
852	21	2026-03-31 16:09:10	1	21\t2026-03-31 16:09:10\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
853	24	2026-03-31 16:12:44	1	24\t2026-03-31 16:12:44\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
854	24	2026-03-31 16:12:46	1	24\t2026-03-31 16:12:46\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
855	4	2026-03-31 16:13:54	1	4\t2026-03-31 16:13:54\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
856	4	2026-03-31 16:13:56	1	4\t2026-03-31 16:13:56\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
857	4	2026-03-31 16:13:59	1	4\t2026-03-31 16:13:59\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
858	4	2026-03-31 16:14:01	1	4\t2026-03-31 16:14:01\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
859	4	2026-03-31 16:14:03	1	4\t2026-03-31 16:14:03\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
860	11	2026-03-31 16:16:27	1	11\t2026-03-31 16:16:27\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
861	11	2026-03-31 16:16:29	1	11\t2026-03-31 16:16:29\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
862	11	2026-03-31 16:16:32	1	11\t2026-03-31 16:16:32\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
863	11	2026-03-31 16:16:34	1	11\t2026-03-31 16:16:34\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
864	11	2026-03-31 16:16:36	1	11\t2026-03-31 16:16:36\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
865	6	2026-03-31 16:16:49	1	6\t2026-03-31 16:16:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
866	32	2026-03-31 16:18:12	1	32\t2026-03-31 16:18:12\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
867	27	2026-03-31 16:23:05	1	27\t2026-03-31 16:23:05\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
868	27	2026-03-31 16:23:08	1	27\t2026-03-31 16:23:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
869	15	2026-03-31 16:29:28	1	15\t2026-03-31 16:29:28\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
870	22	2026-03-31 16:29:49	1	22\t2026-03-31 16:29:49\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
871	22	2026-03-31 16:29:51	1	22\t2026-03-31 16:29:51\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
872	7	2026-03-31 16:31:12	1	7\t2026-03-31 16:31:12\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
873	16	2026-03-31 16:31:19	1	16\t2026-03-31 16:31:19\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
874	26	2026-03-31 16:33:21	1	26\t2026-03-31 16:33:21\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
875	25	2026-03-31 16:40:28	1	25\t2026-03-31 16:40:28\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
876	12	2026-03-31 16:58:09	1	12\t2026-03-31 16:58:09\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
877	12	2026-03-31 16:58:11	1	12\t2026-03-31 16:58:11\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
878	12	2026-03-31 16:58:13	1	12\t2026-03-31 16:58:13\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
879	12	2026-03-31 16:58:17	1	12\t2026-03-31 16:58:17\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
880	13	2026-03-31 17:07:12	1	13\t2026-03-31 17:07:12\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
881	20	2026-03-31 17:07:16	1	20\t2026-03-31 17:07:16\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
882	3	2026-03-31 17:20:52	1	3\t2026-03-31 17:20:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
883	2	2026-03-31 17:21:58	1	2\t2026-03-31 17:21:58\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
884	31	2026-03-31 17:22:08	1	31\t2026-03-31 17:22:08\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
885	26	2026-03-31 17:31:00	1	26\t2026-03-31 17:31:00\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
886	9	2026-03-31 17:34:39	1	9\t2026-03-31 17:34:39\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
887	9	2026-03-31 17:34:52	1	9\t2026-03-31 17:34:52\t1\t1\t1\t0	2026-04-15 03:11:43	2026-04-15 03:11:43	1
\.


--
-- Data for Name: holidays; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.holidays (id, date, description, type, created_at, updated_at) FROM stdin;
3	2026-03-18	Cuti Bersama Hari raya Nyepi	collective_leave	2026-04-15 05:04:42	2026-04-15 05:04:42
4	2026-03-19	Libur Nasional hari raya Nyepi	national	2026-04-15 05:05:32	2026-04-15 05:05:32
5	2026-03-20	Cuti Bersama Idul Fitri 1447 H	collective_leave	2026-04-15 05:06:08	2026-04-15 05:06:08
6	2026-03-21	Libur Nasional Idul Fitri 1447 H	national	2026-04-15 05:06:34	2026-04-15 05:06:34
7	2026-03-22	Libur Nasional Idul Fitri 1447 H	national	2026-04-15 05:06:50	2026-04-15 05:06:50
9	2026-03-24	Cuti Bersama Idul Fitri 1447 H	collective_leave	2026-04-15 05:07:46	2026-04-15 05:07:46
8	2026-03-23	Cuti Bersama Idul Fitri 1447 H	collective_leave	2026-04-15 05:07:29	2026-04-15 05:08:03
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: leave_requests; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.leave_requests (id, employee_id, date, leave_type_id, description, status, created_at, updated_at) FROM stdin;
1	20	2026-03-03	5	Ada Keprluan Keluarga	approved	2026-04-15 05:27:10	2026-04-15 05:27:10
\.


--
-- Data for Name: leave_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.leave_types (id, name, created_at, updated_at) FROM stdin;
1	Sakit	2026-04-14 11:37:11	2026-04-14 11:37:11
2	Izin	2026-04-14 11:37:11	2026-04-14 11:37:11
3	Pulang Cepat	2026-04-14 11:37:11	2026-04-14 11:37:11
4	Tanpa Keterangan	2026-04-14 11:37:11	2026-04-14 11:37:11
5	Masuk Terlambat > 2 Jam	2026-04-15 03:19:38	2026-04-15 03:19:38
6	Lupa Absen Masuk	2026-04-15 03:19:38	2026-04-15 03:19:38
7	Lupa Absen Pulang	2026-04-15 03:19:38	2026-04-15 03:19:38
\.


--
-- Data for Name: location_logs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.location_logs (id, employee_id, datetime, latitude, longitude, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2024_01_01_000000_create_core_attendance_tables	1
5	2026_04_14_112847_create_personal_access_tokens_table	1
6	2026_04_14_000001_add_event_type_to_fingerprint_logs	2
7	2026_04_14_000002_add_base_allowance_to_employees	3
8	2026_04_14_000003_add_counters_to_performance_logs	3
9	2026_04_14_000004_add_base_salary_to_employees	4
10	2026_04_14_000005_drop_base_salary_from_employees	5
11	2026_04_14_000006_add_detail_fields_to_employees	6
12	2026_04_14_000007_create_employee_education_histories_table	6
13	2026_04_14_000008_create_employee_job_histories_table	6
14	2026_04_14_000009_create_employee_rank_histories_table	6
15	2026_04_14_000010_create_employee_placement_histories_table	6
16	2026_04_14_000011_create_employee_training_histories_table	6
17	2026_04_14_000012_create_employee_violation_histories_table	6
18	2026_04_14_000013_create_employee_children_birth_certificates_table	6
19	2026_04_14_000014_add_relationship_to_employee_children_birth_certificates	7
20	2026_04_14_000015_add_schedule_template_id_to_employees	8
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: performance_logs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.performance_logs (id, employee_id, month, year, total_late, total_absent, deduction, overtime, total_allowance, created_at, updated_at, late_count, early_leave_count, missing_attendance_count, alpa_count) FROM stdin;
1	20	3	2026	0	0	0.00	0	0.00	2026-04-15 03:20:38	2026-04-15 05:27:21	0	0	0	0
\.


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: schedule_template_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.schedule_template_details (id, template_id, day_of_week, shift_id, is_wfh, is_off, created_at, updated_at) FROM stdin;
1	1	Monday	1	f	f	2026-04-15 01:40:25	2026-04-15 01:40:25
2	1	Tuesday	1	f	f	2026-04-15 01:40:25	2026-04-15 01:40:25
3	1	Wednesday	1	f	f	2026-04-15 01:40:25	2026-04-15 01:40:25
4	1	Thursday	1	f	f	2026-04-15 01:40:25	2026-04-15 01:40:25
5	1	Saturday	\N	f	t	2026-04-15 01:40:25	2026-04-15 01:40:25
6	1	Sunday	\N	f	t	2026-04-15 01:40:25	2026-04-15 01:40:25
7	2	Monday	2	f	f	2026-04-15 01:53:22	2026-04-15 01:53:22
8	2	Tuesday	\N	f	t	2026-04-15 01:53:22	2026-04-15 01:53:22
9	2	Wednesday	2	f	f	2026-04-15 01:53:22	2026-04-15 01:53:22
10	2	Thursday	\N	f	t	2026-04-15 01:53:22	2026-04-15 01:53:22
11	2	Friday	2	f	f	2026-04-15 01:53:22	2026-04-15 01:53:22
12	2	Saturday	\N	f	t	2026-04-15 01:53:22	2026-04-15 01:53:22
13	2	Sunday	\N	f	t	2026-04-15 01:53:22	2026-04-15 01:53:22
20	4	Monday	3	f	f	2026-04-15 01:55:23	2026-04-15 01:55:23
21	4	Tuesday	3	f	f	2026-04-15 01:55:23	2026-04-15 01:55:23
22	4	Wednesday	3	f	f	2026-04-15 01:55:23	2026-04-15 01:55:23
23	4	Thursday	3	f	f	2026-04-15 01:55:23	2026-04-15 01:55:23
24	4	Friday	3	f	f	2026-04-15 01:55:23	2026-04-15 01:55:23
25	4	Saturday	\N	f	t	2026-04-15 01:55:23	2026-04-15 01:55:23
26	4	Sunday	3	f	f	2026-04-15 01:55:23	2026-04-15 01:55:23
27	5	Monday	3	f	f	2026-04-15 01:55:55	2026-04-15 01:55:55
28	5	Tuesday	3	f	f	2026-04-15 01:55:55	2026-04-15 01:55:55
29	5	Wednesday	3	f	f	2026-04-15 01:55:55	2026-04-15 01:55:55
30	5	Thursday	3	f	f	2026-04-15 01:55:55	2026-04-15 01:55:55
31	5	Friday	3	f	f	2026-04-15 01:55:55	2026-04-15 01:55:55
32	5	Saturday	3	f	f	2026-04-15 01:55:55	2026-04-15 01:55:55
33	5	Sunday	\N	f	t	2026-04-15 01:55:55	2026-04-15 01:55:55
34	3	Monday	\N	f	t	2026-04-15 06:52:44	2026-04-15 06:52:44
35	3	Tuesday	2	f	f	2026-04-15 06:52:44	2026-04-15 06:52:44
36	3	Wednesday	\N	f	t	2026-04-15 06:52:44	2026-04-15 06:52:44
37	3	Thursday	2	f	f	2026-04-15 06:52:44	2026-04-15 06:52:44
38	3	Friday	\N	f	t	2026-04-15 06:52:44	2026-04-15 06:52:44
39	3	Saturday	2	f	f	2026-04-15 06:52:44	2026-04-15 06:52:44
\.


--
-- Data for Name: schedule_templates; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.schedule_templates (id, name, type, description, created_at, updated_at) FROM stdin;
1	ASN	ASN	\N	2026-04-15 01:40:25	2026-04-15 01:40:25
2	Satuan Pengamanan 1	NON ASN	Senin Rabu Jumat	2026-04-15 01:53:22	2026-04-15 01:53:22
3	Satuan Pengamanan 2	NON ASN	Selasa Kamis Sabtu	2026-04-15 01:54:17	2026-04-15 01:54:17
4	Pramubakti 1	NON ASN	Minggu Masuk	2026-04-15 01:55:23	2026-04-15 01:55:23
5	Pramubakti 2	NON ASN	Sabtu Masuk	2026-04-15 01:55:55	2026-04-15 01:55:55
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
M9Gaea4NG3lZETEgkiIUN7FNEXmWFHexUBWkpq2l	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMkxzQlk3UzJKQmxVb1ZZT3gybmVEV0NTYVR6Rm5vRnFhaVhGa2RqcyI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozNDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2VtcGxveWVlcy8yMCI7czo1OiJyb3V0ZSI7czoxNDoiZW1wbG95ZWVzLnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19	1776236645
\.


--
-- Data for Name: settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.settings (id, key, value, created_at, updated_at) FROM stdin;
1	wfh_radius_meters	100	2026-04-14 11:37:11	2026-04-14 11:37:11
2	late_penalty_per_minute	1000	2026-04-14 11:37:11	2026-04-14 11:37:11
3	allowed_late_compensation_minutes	120	2026-04-15 04:50:58	2026-04-15 04:50:58
4	max_overtime_minutes_per_day	240	2026-04-15 04:50:58	2026-04-15 04:50:58
5	penalty_percent_late	1	2026-04-15 04:50:58	2026-04-15 04:50:58
6	penalty_percent_early_leave	1	2026-04-15 04:50:58	2026-04-15 04:50:58
7	penalty_percent_missing_attendance	2	2026-04-15 04:50:58	2026-04-15 04:50:58
8	penalty_percent_alpa	5	2026-04-15 04:50:58	2026-04-15 04:50:58
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) FROM stdin;
1	Admin Bawaslu	kankerry@gmail.com	\N	$2y$12$UnSwrxaI0Eo3Nj/eex.mIO3epSWzQmAXs7Pm4cElBShXgrenLAkYu	RtH2nlNw6KxLkFhceUgvIFO5BlbXgjZsHY8NW3qBZzjo0EcBq6sF5axuejhb	2026-04-14 13:24:14	2026-04-14 13:24:14
\.


--
-- Data for Name: work_shifts; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.work_shifts (id, shift_name, check_in_time, check_out_time, late_tolerance_minutes, overtime_start_time, created_at, updated_at) FROM stdin;
1	Normal ASN	07:30:00	16:00:00	120	16:31:00	2026-04-14 11:37:11	2026-04-15 00:43:58
3	Pramubakti	06:00:00	17:00:00	120	\N	2026-04-15 00:46:10	2026-04-15 06:51:35
2	Satuan Pengamanan	06:00:00	06:00:00	120	\N	2026-04-14 11:37:11	2026-04-15 06:51:52
\.


--
-- Name: attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.attendances_id_seq', 310, true);


--
-- Name: employee_children_birth_certificates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_children_birth_certificates_id_seq', 1, false);


--
-- Name: employee_education_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_education_histories_id_seq', 1, false);


--
-- Name: employee_job_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_job_histories_id_seq', 1, false);


--
-- Name: employee_placement_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_placement_histories_id_seq', 1, false);


--
-- Name: employee_rank_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_rank_histories_id_seq', 1, false);


--
-- Name: employee_schedules_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_schedules_id_seq', 1, false);


--
-- Name: employee_training_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_training_histories_id_seq', 1, false);


--
-- Name: employee_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_types_id_seq', 4, true);


--
-- Name: employee_violation_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employee_violation_histories_id_seq', 1, false);


--
-- Name: employees_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.employees_id_seq', 32, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: fingerprint_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.fingerprint_logs_id_seq', 887, true);


--
-- Name: holidays_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.holidays_id_seq', 9, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: leave_requests_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.leave_requests_id_seq', 1, true);


--
-- Name: leave_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.leave_types_id_seq', 7, true);


--
-- Name: location_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.location_logs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 20, true);


--
-- Name: performance_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.performance_logs_id_seq', 1, true);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 1, false);


--
-- Name: schedule_template_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.schedule_template_details_id_seq', 39, true);


--
-- Name: schedule_templates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.schedule_templates_id_seq', 5, true);


--
-- Name: settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.settings_id_seq', 8, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 1, true);


--
-- Name: work_shifts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.work_shifts_id_seq', 3, true);


--
-- Name: attendances attendances_employee_id_date_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_employee_id_date_unique UNIQUE (employee_id, date);


--
-- Name: attendances attendances_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: employee_children_birth_certificates employee_children_birth_certificates_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_children_birth_certificates
    ADD CONSTRAINT employee_children_birth_certificates_pkey PRIMARY KEY (id);


--
-- Name: employee_education_histories employee_education_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_education_histories
    ADD CONSTRAINT employee_education_histories_pkey PRIMARY KEY (id);


--
-- Name: employee_job_histories employee_job_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_job_histories
    ADD CONSTRAINT employee_job_histories_pkey PRIMARY KEY (id);


--
-- Name: employee_placement_histories employee_placement_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_placement_histories
    ADD CONSTRAINT employee_placement_histories_pkey PRIMARY KEY (id);


--
-- Name: employee_rank_histories employee_rank_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_rank_histories
    ADD CONSTRAINT employee_rank_histories_pkey PRIMARY KEY (id);


--
-- Name: employee_schedules employee_schedules_employee_id_date_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_schedules
    ADD CONSTRAINT employee_schedules_employee_id_date_unique UNIQUE (employee_id, date);


--
-- Name: employee_schedules employee_schedules_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_schedules
    ADD CONSTRAINT employee_schedules_pkey PRIMARY KEY (id);


--
-- Name: employee_training_histories employee_training_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_training_histories
    ADD CONSTRAINT employee_training_histories_pkey PRIMARY KEY (id);


--
-- Name: employee_types employee_types_name_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_types
    ADD CONSTRAINT employee_types_name_unique UNIQUE (name);


--
-- Name: employee_types employee_types_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_types
    ADD CONSTRAINT employee_types_pkey PRIMARY KEY (id);


--
-- Name: employee_violation_histories employee_violation_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_violation_histories
    ADD CONSTRAINT employee_violation_histories_pkey PRIMARY KEY (id);


--
-- Name: employees employees_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees
    ADD CONSTRAINT employees_email_unique UNIQUE (email);


--
-- Name: employees employees_nik_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees
    ADD CONSTRAINT employees_nik_unique UNIQUE (nik);


--
-- Name: employees employees_nip_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees
    ADD CONSTRAINT employees_nip_unique UNIQUE (nip);


--
-- Name: employees employees_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees
    ADD CONSTRAINT employees_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: fingerprint_logs fingerprint_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fingerprint_logs
    ADD CONSTRAINT fingerprint_logs_pkey PRIMARY KEY (id);


--
-- Name: holidays holidays_date_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.holidays
    ADD CONSTRAINT holidays_date_unique UNIQUE (date);


--
-- Name: holidays holidays_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.holidays
    ADD CONSTRAINT holidays_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: leave_requests leave_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_requests
    ADD CONSTRAINT leave_requests_pkey PRIMARY KEY (id);


--
-- Name: leave_types leave_types_name_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_types
    ADD CONSTRAINT leave_types_name_unique UNIQUE (name);


--
-- Name: leave_types leave_types_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_types
    ADD CONSTRAINT leave_types_pkey PRIMARY KEY (id);


--
-- Name: location_logs location_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.location_logs
    ADD CONSTRAINT location_logs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: performance_logs performance_logs_employee_id_month_year_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.performance_logs
    ADD CONSTRAINT performance_logs_employee_id_month_year_unique UNIQUE (employee_id, month, year);


--
-- Name: performance_logs performance_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.performance_logs
    ADD CONSTRAINT performance_logs_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: schedule_template_details schedule_template_details_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.schedule_template_details
    ADD CONSTRAINT schedule_template_details_pkey PRIMARY KEY (id);


--
-- Name: schedule_templates schedule_templates_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.schedule_templates
    ADD CONSTRAINT schedule_templates_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: settings settings_key_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.settings
    ADD CONSTRAINT settings_key_unique UNIQUE (key);


--
-- Name: settings settings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.settings
    ADD CONSTRAINT settings_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: work_shifts work_shifts_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.work_shifts
    ADD CONSTRAINT work_shifts_pkey PRIMARY KEY (id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: personal_access_tokens_expires_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX personal_access_tokens_expires_at_index ON public.personal_access_tokens USING btree (expires_at);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: attendances attendances_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_children_birth_certificates employee_children_birth_certificates_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_children_birth_certificates
    ADD CONSTRAINT employee_children_birth_certificates_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_education_histories employee_education_histories_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_education_histories
    ADD CONSTRAINT employee_education_histories_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_job_histories employee_job_histories_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_job_histories
    ADD CONSTRAINT employee_job_histories_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_placement_histories employee_placement_histories_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_placement_histories
    ADD CONSTRAINT employee_placement_histories_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_rank_histories employee_rank_histories_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_rank_histories
    ADD CONSTRAINT employee_rank_histories_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_schedules employee_schedules_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_schedules
    ADD CONSTRAINT employee_schedules_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_schedules employee_schedules_shift_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_schedules
    ADD CONSTRAINT employee_schedules_shift_id_foreign FOREIGN KEY (shift_id) REFERENCES public.work_shifts(id) ON DELETE SET NULL;


--
-- Name: employee_training_histories employee_training_histories_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_training_histories
    ADD CONSTRAINT employee_training_histories_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employee_violation_histories employee_violation_histories_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employee_violation_histories
    ADD CONSTRAINT employee_violation_histories_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: employees employees_employee_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees
    ADD CONSTRAINT employees_employee_type_id_foreign FOREIGN KEY (employee_type_id) REFERENCES public.employee_types(id);


--
-- Name: employees employees_schedule_template_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.employees
    ADD CONSTRAINT employees_schedule_template_id_foreign FOREIGN KEY (schedule_template_id) REFERENCES public.schedule_templates(id) ON DELETE SET NULL;


--
-- Name: fingerprint_logs fingerprint_logs_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fingerprint_logs
    ADD CONSTRAINT fingerprint_logs_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE SET NULL;


--
-- Name: leave_requests leave_requests_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_requests
    ADD CONSTRAINT leave_requests_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: leave_requests leave_requests_leave_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.leave_requests
    ADD CONSTRAINT leave_requests_leave_type_id_foreign FOREIGN KEY (leave_type_id) REFERENCES public.leave_types(id);


--
-- Name: location_logs location_logs_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.location_logs
    ADD CONSTRAINT location_logs_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: performance_logs performance_logs_employee_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.performance_logs
    ADD CONSTRAINT performance_logs_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES public.employees(id) ON DELETE CASCADE;


--
-- Name: schedule_template_details schedule_template_details_shift_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.schedule_template_details
    ADD CONSTRAINT schedule_template_details_shift_id_foreign FOREIGN KEY (shift_id) REFERENCES public.work_shifts(id) ON DELETE SET NULL;


--
-- Name: schedule_template_details schedule_template_details_template_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.schedule_template_details
    ADD CONSTRAINT schedule_template_details_template_id_foreign FOREIGN KEY (template_id) REFERENCES public.schedule_templates(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict GcJcb36AYneeeefnBsjD4i0XPsXQN8DKrHU8TKC7u9ZxdQiw5b9vCz6YIi9OUBi

