PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
    id            INTEGER  PRIMARY KEY AUTOINCREMENT,
    name          TEXT     NOT NULL,
    username      TEXT     NOT NULL UNIQUE,
    email         TEXT     NOT NULL UNIQUE,
    password_hash TEXT     NOT NULL,
    role          TEXT     NOT NULL DEFAULT 'member'
                           CHECK (role IN ('member', 'trainer', 'admin')),
    date_of_birth DATE     DEFAULT NULL,
    photo         TEXT     DEFAULT NULL,
    phone         TEXT     DEFAULT NULL,
    is_active     INTEGER  NOT NULL DEFAULT 1
                           CHECK (is_active IN (0, 1)),
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS trainers (
    user_id          INTEGER PRIMARY KEY,
    bio              TEXT    DEFAULT NULL,
    specializations  TEXT    DEFAULT NULL,
    certifications   TEXT    DEFAULT NULL,
    years_experience INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS physical_stats (
    user_id      INTEGER  PRIMARY KEY,
    weight_kg    REAL     DEFAULT NULL,
    height_cm    REAL     DEFAULT NULL,
    body_fat_pct REAL     DEFAULT NULL,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS membership_plans (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    name                TEXT    NOT NULL,
    description         TEXT    DEFAULT NULL,
    price               REAL    NOT NULL CHECK (price >= 0),
    access_level        TEXT    NOT NULL DEFAULT 'basic'
                                CHECK (access_level IN ('basic', 'premium', 'vip')),
    duration_months     INTEGER NOT NULL CHECK (duration_months > 0),
    monthly_class_limit INTEGER DEFAULT NULL CHECK (monthly_class_limit IS NULL OR monthly_class_limit > 0)
);

CREATE TABLE IF NOT EXISTS subscriptions (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id          INTEGER NOT NULL,
    membership_plan_id INTEGER NOT NULL,
    start_date         DATE    NOT NULL,
    end_date           DATE    NOT NULL,
    status             TEXT    NOT NULL DEFAULT 'active'
                               CHECK (status IN ('active', 'expired', 'cancelled')),
    FOREIGN KEY (member_id)          REFERENCES users(id)            ON DELETE CASCADE,
    FOREIGN KEY (membership_plan_id) REFERENCES membership_plans(id) ON DELETE RESTRICT
);


CREATE TABLE IF NOT EXISTS class_types (
    id                       INTEGER PRIMARY KEY AUTOINCREMENT,
    name                     TEXT    NOT NULL,
    description              TEXT    DEFAULT NULL,
    category                 TEXT    DEFAULT NULL,
    difficulty_level         TEXT    NOT NULL DEFAULT 'beginner'
                                     CHECK (difficulty_level IN ('beginner', 'intermediate', 'advanced')),
    default_duration_minutes INTEGER NOT NULL DEFAULT 60
                                     CHECK (default_duration_minutes > 0)
);


CREATE TABLE IF NOT EXISTS rooms (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    name     TEXT    NOT NULL,
    location TEXT    DEFAULT NULL,
    capacity INTEGER NOT NULL CHECK (capacity > 0),
    status   TEXT    NOT NULL DEFAULT 'active'
                    CHECK (status IN ('active', 'maintenance', 'inactive'))
);


CREATE TABLE IF NOT EXISTS equipment (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT    NOT NULL,
    type        TEXT    NOT NULL CHECK (type IN ('cardio', 'strength', 'flexibility', 'other')),
    description TEXT    DEFAULT NULL,
    photo       TEXT    DEFAULT NULL,
    status      TEXT    NOT NULL DEFAULT 'available'
                        CHECK (status IN ('available', 'reserved', 'maintenance'))
);


CREATE TABLE IF NOT EXISTS room_equipment (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    room_id      INTEGER NOT NULL,
    equipment_id INTEGER NOT NULL,
    quantity     INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
    UNIQUE (room_id, equipment_id),
    FOREIGN KEY (room_id)      REFERENCES rooms(id)     ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS class_sessions (
    id            INTEGER  PRIMARY KEY AUTOINCREMENT,
    class_type_id INTEGER  NOT NULL,
    trainer_id    INTEGER  NOT NULL,
    room_id       INTEGER  NOT NULL,
    start_time    DATETIME NOT NULL,
    end_time      DATETIME NOT NULL,
    capacity      INTEGER  NOT NULL CHECK (capacity > 0),
    status        TEXT     NOT NULL DEFAULT 'scheduled'
                           CHECK (status IN ('scheduled', 'ongoing', 'completed', 'cancelled')),
    CHECK (end_time > start_time),
    FOREIGN KEY (class_type_id) REFERENCES class_types(id)   ON DELETE RESTRICT,
    FOREIGN KEY (trainer_id)    REFERENCES users(id)          ON DELETE RESTRICT,
    FOREIGN KEY (room_id)       REFERENCES rooms(id)          ON DELETE RESTRICT
);


CREATE TABLE IF NOT EXISTS class_enrollments (
    id                INTEGER  PRIMARY KEY AUTOINCREMENT,
    member_id         INTEGER  NOT NULL,
    class_session_id  INTEGER  NOT NULL,
    enrolled_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status            TEXT     NOT NULL DEFAULT 'enrolled'
                               CHECK (status IN ('enrolled', 'waitlist', 'cancelled')),
    waitlist_position INTEGER  DEFAULT NULL,
    UNIQUE (member_id, class_session_id),
    FOREIGN KEY (member_id)        REFERENCES users(id)          ON DELETE CASCADE,
    FOREIGN KEY (class_session_id) REFERENCES class_sessions(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS reviews (
    id               INTEGER  PRIMARY KEY AUTOINCREMENT,
    member_id        INTEGER  NOT NULL,
    class_session_id INTEGER  NOT NULL,
    rating           INTEGER  NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment          TEXT     DEFAULT NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (member_id, class_session_id),
    FOREIGN KEY (member_id)        REFERENCES users(id)          ON DELETE CASCADE,
    FOREIGN KEY (class_session_id) REFERENCES class_sessions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS trainer_availability_slots (
    id         INTEGER  PRIMARY KEY AUTOINCREMENT,
    trainer_id INTEGER  NOT NULL,
    start_time DATETIME NOT NULL,
    end_time   DATETIME NOT NULL,
    is_active  INTEGER  NOT NULL DEFAULT 1
                       CHECK (is_active IN (0, 1)),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (end_time > start_time),
    FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS personal_training_bookings (
    id                   INTEGER  PRIMARY KEY AUTOINCREMENT,
    member_id            INTEGER  NOT NULL,
    trainer_id           INTEGER  NOT NULL,
    availability_slot_id INTEGER  DEFAULT NULL,
    start_time           DATETIME NOT NULL,
    end_time             DATETIME NOT NULL,
    status               TEXT     NOT NULL DEFAULT 'pending'
                                  CHECK (status IN ('pending', 'confirmed', 'cancelled', 'completed')),
    notes                TEXT     DEFAULT NULL,
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (end_time > start_time),
    FOREIGN KEY (member_id)            REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trainer_id)           REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (availability_slot_id) REFERENCES trainer_availability_slots(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id         INTEGER  PRIMARY KEY AUTOINCREMENT,
    name       TEXT     NOT NULL,
    email      TEXT     NOT NULL,
    subject    TEXT     DEFAULT NULL,
    message    TEXT     NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

