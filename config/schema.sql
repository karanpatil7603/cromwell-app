-- ============================================================
-- php_auth  —  PostgreSQL Schema
-- ============================================================

CREATE DATABASE php_auth;
\c php_auth

-- ── Lookup ────────────────────────────────────────────────
CREATE TABLE countries (
    id   SMALLSERIAL PRIMARY KEY,
    code CHAR(2)      NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL
);

INSERT INTO countries (code, name) VALUES
('GB','United Kingdom'),('US','United States'),('IN','India'),
('AU','Australia'),('CA','Canada'),('DE','Germany'),
('FR','France'),('AE','UAE'),('SG','Singapore'),('NZ','New Zealand');

-- ── Users ─────────────────────────────────────────────────
CREATE TABLE users (
    id            SERIAL       PRIMARY KEY,
    -- Name
    title         VARCHAR(10)  NOT NULL,
    forenames     VARCHAR(100) NOT NULL,
    surname       VARCHAR(100) NOT NULL,
    -- Auth
    email         VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    -- Profile extras
    gender        VARCHAR(20)  NULL,
    dob           DATE         NOT NULL,
    bio           TEXT         NULL,
    avatar        VARCHAR(255) NULL,         -- filename only
    -- Contact
    mobile_phone  VARCHAR(30)  NOT NULL,
    other_phone   VARCHAR(30)  NULL,
    -- Address
    address_line1 VARCHAR(150) NULL,
    address_line2 VARCHAR(150) NULL,
    city          VARCHAR(100) NULL,
    state_region  VARCHAR(100) NULL,
    postcode      VARCHAR(20)  NULL,
    country_id    SMALLINT     NULL REFERENCES countries(id) ON DELETE SET NULL,
    -- Account
    role          VARCHAR(20)  NOT NULL DEFAULT 'user',
    is_active     BOOLEAN      NOT NULL DEFAULT TRUE,
    login_count   INT          NOT NULL DEFAULT 0,
    last_login_at TIMESTAMPTZ  NULL,
    -- Audit
    created_at    TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    updated_at    TIMESTAMPTZ  NULL
);

CREATE INDEX ON users (email);
CREATE INDEX ON users (is_active);

-- Auto updated_at
CREATE OR REPLACE FUNCTION fn_set_updated_at()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
BEGIN NEW.updated_at = NOW(); RETURN NEW; END;
$$;

CREATE TRIGGER trg_users_updated
    BEFORE UPDATE ON users
    FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

-- ── Seed demo user  (password: Admin@123) ─────────────────
INSERT INTO users (
    title, forenames, surname, email, password_hash,
    dob, gender, mobile_phone, city, country_id, role, is_active
) VALUES (
    'Mr','John','Doe','admin@demo.com',
    '$2y$12$6t.jNJRG/VEfbhNJ9A7g0.v/PItDU0yCLVKUHPGPP1KlLVf5k2t4C',
    '1990-06-15','male','+44 7700 900001','London',
    (SELECT id FROM countries WHERE code='GB'),
    'admin', TRUE
);
