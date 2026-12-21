-- Permite que el QQ Total facturado de una liquidacion difiera de la suma
-- de QQ Neto de sus boletas, guardando la diferencia (igual que en el Excel).
ALTER TABLE CONT_COMPRA_LIQUIDACION
    ADD COLUMN DIFERENCIA_QQ DECIMAL(12,4) NOT NULL DEFAULT 0 AFTER QQ_TOTAL;
