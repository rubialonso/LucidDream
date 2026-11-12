-- Catálogo definitivo de LucidDream, 27 álbumes y rutas JPEG.
-- Requiere la tabla productos creada por database/lucid_dream.sql
-- Compatible con la base local reconstruida anteriormente.
-- No cambia ni inventa precios existentes.
-- No incluye bytes de imágenes: copiar archivos JPEG a img/albums/.
-- ADVERTENCIA: Los IDs 1-27 se reservan para este catálogo; no usar
-- sobre una base con productos distintos o ventas históricas sin revisión previa.

USE lucid_dream;

INSERT INTO productos (id, album, artista, imagen)
VALUES
(1, 'Perfume', 'NCT DOJAEJUNG', 'img/albums/perfume.jpeg'),
(2, 'Lowlife Princess: Noir', 'BIBI', 'img/albums/lowlife-princess.jpeg'),
(3, 'The Drug in Me Is You', 'Falling in Reverse', 'img/albums/drug-in-me-is-you.jpeg'),
(4, 'Xscape', 'Michael Jackson', 'img/albums/xscape.jpeg'),
(5, 'A Fever You Can''t Sweat Out', 'Panic! at the Disco', 'img/albums/a-fever.jpeg'),
(6, 'Cardiology', 'Good Charlotte', 'img/albums/cardiology.jpeg'),
(7, 'COUNTDOWN', 'EXO', 'img/albums/countdown.jpeg'),
(8, 'XII (Gotta Go)', 'CHUNG HA', 'img/albums/gotta-go.jpeg'),
(9, 'D-2', 'Agust D', 'img/albums/d-2.jpeg'),
(10, 'Collide with the Sky', 'Pierce the Veil', 'img/albums/collide-with-the-sky.jpeg'),
(11, 'Feeling Sensation', 'SF9', 'img/albums/feeling-sensation.jpeg'),
(12, 'The Movie Star', 'BewhY', 'img/albums/the-movie-star.jpeg'),
(13, 'Moodswings in This Order', 'DPR IAN', 'img/albums/moodswings-in-this-order.jpeg'),
(14, 'BAMESIS', 'BamBam', 'img/albums/bamesis.jpeg'),
(15, 'THE SIN:BLISS', 'ENHYPEN', 'img/albums/the-sin-bliss.jpeg'),
(16, 'Maenarawanai', 'ATARASHII GAKKO!', 'img/albums/maenarawanai.jpeg'),
(17, 'ZONE (Closer)', 'JIHYO', 'img/albums/closer.jpeg'),
(18, '9loryUS (Summer Breeze)', 'SF9', 'img/albums/summer-breeze.jpeg'),
(19, 'Lil'' Touch', 'Girls'' Generation-Oh!GG', 'img/albums/lil-touch.jpeg'),
(20, 'One-X', 'Three Days Grace', 'img/albums/one-x.jpeg'),
(21, 'Shock Value', 'Timbaland', 'img/albums/shock-value.jpeg'),
(22, 'The Shadow Side', 'Andy Black', 'img/albums/the-shadow-side.jpeg'),
(23, 'Voicenotes', 'Charlie Puth', 'img/albums/voicenotes.jpeg'),
(24, 'Hyper Knife (Original Soundtrack)', 'Various Artists', 'img/albums/hyper-knife.jpeg'),
(25, 'Superache', 'Conan Gray', 'img/albums/superache.jpeg'),
(26, 'MAYHEM', 'Lady Gaga', 'img/albums/mayhem.jpeg'),
(27, 'Demon Days', 'Gorillaz', 'img/albums/demon-days.jpeg')
ON DUPLICATE KEY UPDATE
  album = VALUES(album),
  artista = VALUES(artista),
  imagen = VALUES(imagen);

-- Comprobar catálogo:
SELECT id, album, artista, precio, imagen
FROM productos
WHERE id BETWEEN 1 AND 27
ORDER BY id;
