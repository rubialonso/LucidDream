-- LucidDream / Catálogo de 27 lanzamientos
-- Ejecutar UNA VEZ después de database/lucid_dream.sql.
-- Los precios se dejan NULL porque todavía no se asignaron.
-- Las portadas se dejan NULL hasta contar con archivos autorizados.
-- No elimina productos previos.
USE lucid_dream;

ALTER TABLE productos
  MODIFY COLUMN precio DECIMAL(10,2) NULL DEFAULT NULL,
  ADD COLUMN imagen VARCHAR(500) NULL DEFAULT NULL;

INSERT INTO productos (album, artista, precio, imagen)
SELECT nuevos.album, nuevos.artista, NULL, NULL
FROM (
SELECT 'Perfume' AS album, 'NCT DOJAEJUNG' AS artista
UNION ALL
SELECT 'Lowlife Princess: Noir' AS album, 'BIBI' AS artista
UNION ALL
SELECT 'The Drug in Me Is You' AS album, 'Falling in Reverse' AS artista
UNION ALL
SELECT 'Xscape' AS album, 'Michael Jackson' AS artista
UNION ALL
SELECT 'A Fever You Can''t Sweat Out' AS album, 'Panic! at the Disco' AS artista
UNION ALL
SELECT 'Cardiology' AS album, 'Good Charlotte' AS artista
UNION ALL
SELECT 'COUNTDOWN' AS album, 'EXO' AS artista
UNION ALL
SELECT 'XII (Gotta Go)' AS album, 'CHUNG HA' AS artista
UNION ALL
SELECT 'D-2' AS album, 'Agust D' AS artista
UNION ALL
SELECT 'Collide with the Sky' AS album, 'Pierce the Veil' AS artista
UNION ALL
SELECT 'Feeling Sensation' AS album, 'SF9' AS artista
UNION ALL
SELECT 'The Movie Star' AS album, 'BewhY' AS artista
UNION ALL
SELECT 'Moodswings in This Order' AS album, 'DPR IAN' AS artista
UNION ALL
SELECT '007 (feat. Syd)' AS album, 'TABBER' AS artista
UNION ALL
SELECT 'Dnsg' AS album, 'CHANGMO' AS artista
UNION ALL
SELECT 'Maenarawanai' AS album, 'ATARASHII GAKKO!' AS artista
UNION ALL
SELECT 'ZONE (Closer)' AS album, 'JIHYO' AS artista
UNION ALL
SELECT '9loryUS (Summer Breeze)' AS album, 'SF9' AS artista
UNION ALL
SELECT 'Lil'' Touch' AS album, 'Girls'' Generation-Oh!GG' AS artista
UNION ALL
SELECT 'One-X' AS album, 'Three Days Grace' AS artista
UNION ALL
SELECT 'Shock Value' AS album, 'Timbaland' AS artista
UNION ALL
SELECT 'The Shadow Side' AS album, 'Andy Black' AS artista
UNION ALL
SELECT 'Voicenotes' AS album, 'Charlie Puth' AS artista
UNION ALL
SELECT 'Hyper Knife (Original Soundtrack)' AS album, 'Various Artists' AS artista
UNION ALL
SELECT 'Superache' AS album, 'Conan Gray' AS artista
UNION ALL
SELECT 'MAYHEM' AS album, 'Lady Gaga' AS artista
UNION ALL
SELECT 'Demon Days' AS album, 'Gorillaz' AS artista
) AS nuevos
WHERE NOT EXISTS (
  SELECT 1 FROM productos p
  WHERE p.album = nuevos.album AND p.artista = nuevos.artista
);
