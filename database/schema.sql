-- BIASHARA PRO TZ: msingi wa database (PostgreSQL)
-- Tumia baada ya kuanzisha database ya PostgreSQL.
CREATE TABLE businesses (
  id BIGSERIAL PRIMARY KEY,
  owner_name VARCHAR(120) NOT NULL,
  business_name VARCHAR(160) NOT NULL,
  business_type VARCHAR(60) NOT NULL,
  phone VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(190) UNIQUE,
  password_hash TEXT NOT NULL,
  plan VARCHAR(20) NOT NULL DEFAULT 'free' CHECK (plan IN ('free','pro','business')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE products (
  id BIGSERIAL PRIMARY KEY,
  business_id BIGINT NOT NULL REFERENCES businesses(id) ON DELETE CASCADE,
  name VARCHAR(160) NOT NULL,
  sku VARCHAR(80),
  quantity NUMERIC(12,2) NOT NULL DEFAULT 0,
  buying_price NUMERIC(12,2) NOT NULL DEFAULT 0,
  selling_price NUMERIC(12,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_products_business ON products(business_id);
