-- Upgrade v2: estimasi berat/dimensi pada permintaan + penjelasan jenis sampah.
-- Aman dijalankan pada database yang sudah berisi data (data lama tidak dihapus).
-- phpMyAdmin: pilih database waste_collection > tab SQL > tempel isi file ini > Go.
USE waste_collection;

ALTER TABLE waste_types
  ADD COLUMN description VARCHAR(255) NOT NULL DEFAULT '' AFTER is_recyclable;

ALTER TABLE pickup_requests
  ADD COLUMN est_weight_kg DECIMAL(6,1)      NULL AFTER schedule_id,
  ADD COLUMN est_length_cm SMALLINT UNSIGNED NULL AFTER est_weight_kg,
  ADD COLUMN est_width_cm  SMALLINT UNSIGNED NULL AFTER est_length_cm,
  ADD COLUMN est_height_cm SMALLINT UNSIGNED NULL AFTER est_width_cm;

UPDATE waste_types SET description = 'Food scraps, garden trimmings and other biodegradable material. Examples: vegetable peels, leftover rice, dry leaves. Collected for composting.' WHERE type_name = 'Organic';
UPDATE waste_types SET description = 'Clean paper, cardboard, glass, plastic and metal that can be reused. Examples: bottles, cans, newspapers, cardboard boxes. Rinse and keep dry.' WHERE type_name = 'Recyclable';
UPDATE waste_types SET description = 'Items that can harm people or the environment. Examples: batteries, paint, chemicals, light bulbs. Pack separately and mention it in the notes.' WHERE type_name = 'Hazardous';
UPDATE waste_types SET description = 'Everyday household waste that cannot be recycled or composted. Examples: used tissues, snack wrappers, broken ceramics.' WHERE type_name = 'General';
UPDATE waste_types SET description = 'Old devices and appliances. Examples: phones, chargers, cables, monitors, small appliances. Remove the batteries if you can.' WHERE type_name = 'Electronic';
UPDATE waste_types SET description = 'Large or heavy items that do not fit in a bag. Examples: furniture, mattresses, large appliances. Please add a size estimate.' WHERE type_name = 'Bulky';
