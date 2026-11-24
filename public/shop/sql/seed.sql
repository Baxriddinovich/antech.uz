INSERT INTO categories (name, slug, sort_order) VALUES
('Smartfonlar', 'smartfonlar', 1),
('Planshetlar', 'planshetlar', 2),
('Quloqchinlar', 'quloqchinlar', 3),
('Zaryadlovchilar', 'zaryadlovchilar', 4),
('Aksessuarlar', 'aksessuarlar', 5);

INSERT INTO brands (name, slug, sort_order) VALUES
('Apple', 'apple', 1),
('Samsung', 'samsung', 2),
('Xiaomi', 'xiaomi', 3),
('Realme', 'realme', 4),
('Anker', 'anker', 5);

INSERT INTO products (name, slug, description, category_id, brand_id, price, old_price, image_path, stock, specs) VALUES
('iPhone 15 Pro 128GB', 'iphone-15-pro-128gb', 'Apple A17 Pro chip, titanium korpus, 48MP kamera.', 1, 1, 14500000, 15800000, 'iphone-15-pro-128gb.jpg', 8, '{"RAM":"8GB","Xotira":"128GB","Ekran":"6.1\""}'),
('iPhone 14 256GB', 'iphone-14-256gb', 'A15 Bionic chip, Super Retina XDR ekran.', 1, 1, 11200000, NULL, 'iphone-14-256gb.jpg', 5, '{"RAM":"6GB","Xotira":"256GB","Ekran":"6.1\""}'),
('Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra', 'Snapdragon 8 Gen 3, S-Pen, 200MP kamera.', 1, 2, 13900000, 15000000, 'samsung-galaxy-s24-ultra.jpg', 6, '{"RAM":"12GB","Xotira":"256GB","Ekran":"6.8\""}'),
('Samsung Galaxy A55', 'samsung-galaxy-a55', 'O''rta segmentdagi ishonchli smartfon.', 1, 2, 4200000, NULL, 'samsung-galaxy-a55.jpg', 15, '{"RAM":"8GB","Xotira":"128GB","Ekran":"6.6\""}'),
('Xiaomi 14T', 'xiaomi-14t', 'Leica kamera, tezkor zaryadlash 67W.', 1, 3, 6800000, 7400000, 'xiaomi-14t.jpg', 10, '{"RAM":"12GB","Xotira":"256GB","Ekran":"6.67\""}'),
('Redmi Note 13 Pro', 'redmi-note-13-pro', 'Narxiga mos eng yaxshi tanlov.', 1, 3, 3100000, NULL, 'redmi-note-13-pro.jpg', 20, '{"RAM":"8GB","Xotira":"256GB","Ekran":"6.67\""}'),
('Realme 12 Pro', 'realme-12-pro', 'Zamonaviy dizayn, kuchli kamera.', 1, 4, 3600000, NULL, 'realme-12-pro.jpg', 12, '{"RAM":"8GB","Xotira":"256GB","Ekran":"6.7\""}'),
('iPad 10th Gen', 'ipad-10th-gen', 'A14 Bionic chip, 10.9" Liquid Retina ekran.', 2, 1, 6200000, NULL, 'ipad-10th-gen.jpg', 7, '{"RAM":"4GB","Xotira":"64GB","Ekran":"10.9\""}'),
('Xiaomi Pad 6', 'xiaomi-pad-6', '144Hz ekran, kuchli batareya.', 2, 3, 4300000, 4700000, 'xiaomi-pad-6.jpg', 9, '{"RAM":"8GB","Xotira":"256GB","Ekran":"11\""}'),
('AirPods Pro 2', 'airpods-pro-2', 'Faol shovqin bostirish, Spatial Audio.', 3, 1, 2900000, 3200000, 'airpods-pro-2.jpg', 18, '{"Turi":"TWS","Shovqin bostirish":"Ha"}'),
('Samsung Galaxy Buds 2', 'samsung-galaxy-buds-2', 'Yengil va qulay simsiz quloqchinlar.', 3, 2, 1450000, NULL, 'samsung-galaxy-buds-2.jpg', 22, '{"Turi":"TWS","Shovqin bostirish":"Ha"}'),
('Anker 20W Zaryadlovchi', 'anker-20w-zaryadlovchi', 'Tezkor zaryadlash, PD texnologiyasi.', 4, 5, 220000, NULL, 'anker-20w-zaryadlovchi.jpg', 40, '{"Quvvat":"20W","Port":"USB-C"}');
