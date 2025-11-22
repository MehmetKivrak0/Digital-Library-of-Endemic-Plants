-- Update Digital Library to keep only 5 Mediterranean countries
-- Keep existing plants for Turkey and other selected countries

USE digital_library;

-- Remove only the unwanted countries
-- CASCADE will automatically delete plants for these countries
DELETE FROM countries WHERE code NOT IN ('TR', 'ES', 'IT', 'GR', 'PT');

-- Check if all 5 countries exist, if not add them
INSERT INTO countries (name, code, flag_emoji) 
SELECT 'Turkey', 'TR', '🇹🇷' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE code = 'TR');

INSERT INTO countries (name, code, flag_emoji) 
SELECT 'Spain', 'ES', '🇪🇸' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE code = 'ES');

INSERT INTO countries (name, code, flag_emoji) 
SELECT 'Italy', 'IT', '🇮🇹' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE code = 'IT');

INSERT INTO countries (name, code, flag_emoji) 
SELECT 'Greece', 'GR', '🇬🇷' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE code = 'GR');

INSERT INTO countries (name, code, flag_emoji) 
SELECT 'Portugal', 'PT', '🇵🇹' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE code = 'PT');

-- Display result
SELECT 'Database updated! Removed: Germany, France, Poland, Netherlands, Belgium' as Status;
SELECT 'Kept countries with their plants: Turkey, Spain, Italy, Greece, Portugal' as Result;

