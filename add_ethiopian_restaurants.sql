-- Add Ethiopian restaurants
INSERT INTO restaurants (name, description, address, phone, email, opening_hours, cuisine_type, image_url, average_rating) VALUES 
('Addis Ababa Restaurant', 'Authentic Ethiopian cuisine featuring traditional injera and diverse wots (stews)', 'Bole Road, Addis Ababa', '+251-111-234567', 'info@addisababarestaurant.com', '10:00-22:00', 'Ethiopian', 'ethiopian_restaurant1.jpg', 4.7),
('Habesha Restaurant', 'Experience the rich flavors of Ethiopia with our family recipes passed down through generations', 'Meskel Square, Addis Ababa', '+251-111-876543', 'contact@habesharestaurant.com', '11:00-23:00', 'Ethiopian', 'ethiopian_restaurant2.jpg', 4.5),
('Yod Abyssinia', 'Traditional Ethiopian dining with cultural performances and authentic atmosphere', 'Bole Atlas, Addis Ababa', '+251-116-612345', 'reservations@yodabyssinia.com', '12:00-23:00', 'Ethiopian', 'ethiopian_restaurant3.jpg', 4.8),
('Lucy Ethiopian Restaurant', 'Named after the famous archaeological discovery, serving genuine Ethiopian delicacies', 'Kazanchis, Addis Ababa', '+251-115-543210', 'hello@lucyrestaurant.com', '11:00-22:00', 'Ethiopian', 'ethiopian_restaurant4.jpg', 4.6),
('Kategna Restaurant', 'Modern take on classic Ethiopian dishes with a contemporary dining atmosphere', 'Bole Medhanialem, Addis Ababa', '+251-112-987654', 'info@kategnarestaurant.com', '10:30-22:30', 'Ethiopian', 'ethiopian_restaurant5.jpg', 4.4);

-- Add menu categories for each restaurant
INSERT INTO menu_categories (restaurant_id, name) VALUES 
((SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant'), 'Main Dishes'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant'), 'Vegetarian Dishes'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant'), 'Beverages'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant'), 'Meat Dishes'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant'), 'Vegetarian Options'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant'), 'Drinks'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia'), 'Signature Dishes'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia'), 'Vegetarian Selection'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia'), 'Beverages'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant'), 'Traditional Dishes'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant'), 'Vegetarian Plates'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant'), 'Drinks'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant'), 'House Specialties'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant'), 'Vegetarian Choices'),
((SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant'), 'Beverages');

-- Add menu items for Addis Ababa Restaurant
INSERT INTO menu_items (category_id, name, description, price, image_url, is_available) VALUES
((SELECT category_id FROM menu_categories WHERE name = 'Main Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant')), 'Doro Wat', 'Spicy chicken stew served with injera bread', 12.99, 'doro_wat.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Main Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant')), 'Tibs', 'Sautéed meat chunks with vegetables and berbere spice', 14.99, 'tibs.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Vegetarian Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant')), 'Misir Wat', 'Spiced red lentil stew', 10.99, 'misir_wat.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Beverages' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Addis Ababa Restaurant')), 'Ethiopian Coffee', 'Traditional coffee ceremony experience', 4.99, 'ethiopian_coffee.jpg', 1);

-- Add menu items for Habesha Restaurant
INSERT INTO menu_items (category_id, name, description, price, image_url, is_available) VALUES
((SELECT category_id FROM menu_categories WHERE name = 'Meat Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant')), 'Kitfo', 'Minced raw beef seasoned with mitmita and niter kibbeh', 15.99, 'kitfo.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Meat Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant')), 'Zilzil Tibs', 'Tender strips of beef sautéed with onions and peppers', 16.99, 'zilzil_tibs.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Vegetarian Options' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant')), 'Shiro', 'Spiced chickpea stew', 11.99, 'shiro.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Drinks' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Habesha Restaurant')), 'Tej', 'Ethiopian honey wine', 6.99, 'tej.jpg', 1);

-- Add menu items for Yod Abyssinia
INSERT INTO menu_items (category_id, name, description, price, image_url, is_available) VALUES
((SELECT category_id FROM menu_categories WHERE name = 'Signature Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia')), 'Beyaynetu', 'Colorful vegetarian platter with various dishes', 13.99, 'beyaynetu.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Signature Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia')), 'Gomen Besiga', 'Collard greens with beef', 15.99, 'gomen_besiga.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Vegetarian Selection' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia')), 'Kik Alicha', 'Yellow split pea stew', 10.99, 'kik_alicha.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Beverages' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Yod Abyssinia')), 'Spris', 'Layered fruit juice drink', 5.99, 'spris.jpg', 1);

-- Add menu items for Lucy Ethiopian Restaurant
INSERT INTO menu_items (category_id, name, description, price, image_url, is_available) VALUES
((SELECT category_id FROM menu_categories WHERE name = 'Traditional Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant')), 'Dulet', 'Spiced mixture of minced tripe, liver and beef', 14.99, 'dulet.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Traditional Dishes' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant')), 'Awaze Tibs', 'Spicy marinated beef tibs', 16.99, 'awaze_tibs.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Vegetarian Plates' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant')), 'Atkilt Wot', 'Cabbage, carrots and potatoes in a mild sauce', 11.99, 'atkilt_wot.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Drinks' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Lucy Ethiopian Restaurant')), 'Buna', 'Ethiopian coffee', 4.99, 'buna.jpg', 1);

-- Add menu items for Kategna Restaurant
INSERT INTO menu_items (category_id, name, description, price, image_url, is_available) VALUES
((SELECT category_id FROM menu_categories WHERE name = 'House Specialties' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant')), 'Special Kitfo', 'Premium minced raw beef with herbs and spices', 17.99, 'special_kitfo.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'House Specialties' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant')), 'Kategna Special Tibs', 'House special beef tibs with berbere sauce', 18.99, 'kategna_tibs.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Vegetarian Choices' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant')), 'Dinich Wot', 'Potato stew with berbere sauce', 12.99, 'dinich_wot.jpg', 1),
((SELECT category_id FROM menu_categories WHERE name = 'Beverages' AND restaurant_id = (SELECT restaurant_id FROM restaurants WHERE name = 'Kategna Restaurant')), 'Macchiato', 'Ethiopian style macchiato coffee', 3.99, 'macchiato.jpg', 1);