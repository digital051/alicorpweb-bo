-- Auditoría de referencias antiguas a S3 dentro de la base de datos.
-- Este archivo SOLO consulta; no modifica datos.

SELECT 'ld_ali_documentos.url_pdf' AS origen, id, url_pdf AS valor
FROM ld_ali_documentos
WHERE url_pdf LIKE '%amazonaws.com%';

SELECT 'ld_ali_documentos.contenido' AS origen, id, contenido AS valor
FROM ld_ali_documentos
WHERE contenido LIKE '%amazonaws.com%';

SELECT 'ld_ali_noticias.image_desk' AS origen, id, image_desk AS valor
FROM ld_ali_noticias
WHERE image_desk LIKE '%amazonaws.com%';

SELECT 'ld_ali_noticias.image_mobile' AS origen, id, image_mobile AS valor
FROM ld_ali_noticias
WHERE image_mobile LIKE '%amazonaws.com%';

SELECT 'ld_ali_noticias.contenido' AS origen, id, contenido AS valor
FROM ld_ali_noticias
WHERE contenido LIKE '%amazonaws.com%';

SELECT 'ld_ali_banner.imagen_web' AS origen, id, imagen_web AS valor
FROM ld_ali_banner
WHERE imagen_web LIKE '%amazonaws.com%';

SELECT 'ld_ali_banner.imagen_mobile' AS origen, id, imagen_mobile AS valor
FROM ld_ali_banner
WHERE imagen_mobile LIKE '%amazonaws.com%';

SELECT 'ld_ali_banner.url' AS origen, id, url AS valor
FROM ld_ali_banner
WHERE url LIKE '%amazonaws.com%';
