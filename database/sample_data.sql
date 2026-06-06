-- =====================================================
-- Sample Data for Shrabon Decorator & Event Management
-- =====================================================

USE shrabon_event_management;

-- =====================================================
-- INSERT ADMIN USERS
-- =====================================================

-- Password: admin123 (hashed with password_hash)
INSERT INTO users (email, password, role, status) VALUES
('jisan@shrabonevent.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active'),
('shrabon@shrabonevent.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active'),
('mithila@shrabonevent.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Admin details for the three owners
INSERT INTO admins (user_id, full_name, phone, position, permissions) VALUES
(1, 'Jisan Durjoy', '+880 1712-345678', 'Co-Founder & CEO', '["all"]'),
(2, 'Shrabon', '+880 1812-345679', 'Co-Founder & Creative Director', '["all"]'),
(3, 'Mithila', '+880 1912-345680', 'Co-Founder & Operations Manager', '["all"]');

-- =====================================================
-- INSERT STAFF USERS
-- =====================================================

-- Password: staff123
INSERT INTO users (email, password, role, status) VALUES
('karim@shrabonevent.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active'),
('rahim@shrabonevent.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active'),
('sadia@shrabonevent.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active');

INSERT INTO staff (user_id, full_name, phone, email, position, department, salary, joining_date, status) VALUES
(4, 'Abdul Karim', '+880 1712-111111', 'karim@shrabonevent.com', 'Event Coordinator', 'Operations', 30000.00, '2024-01-15', 'active'),
(5, 'Abdur Rahim', '+880 1812-222222', 'rahim@shrabonevent.com', 'Decoration Manager', 'Creative', 35000.00, '2024-02-01', 'active'),
(6, 'Sadia Rahman', '+880 1912-333333', 'sadia@shrabonevent.com', 'Customer Relations', 'Support', 28000.00, '2024-03-10', 'active');

-- =====================================================
-- INSERT CLIENT USERS (Sample)
-- =====================================================

-- Password: client123
INSERT INTO users (email, password, role, status) VALUES
('client1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'active'),
('client2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'active');

INSERT INTO clients (user_id, full_name, phone, email, address, city) VALUES
(7, 'Anika Islam', '+880 1711-444444', 'client1@example.com', 'House 12, Road 5, Dhanmondi', 'Dhaka'),
(8, 'Fahim Ahmed', '+880 1811-555555', 'client2@example.com', 'Flat 3A, Green Avenue, Gulshan', 'Dhaka');

-- =====================================================
-- INSERT EVENT CATEGORIES
-- =====================================================

INSERT INTO event_categories (name, slug, description, icon, display_order, is_active) VALUES
('Wedding', 'wedding', 'Complete wedding planning and decoration services', 'fas fa-rings-wedding', 1, 1),
('Gaye Holud', 'gaye-holud', 'Traditional Gaye Holud ceremony decoration and planning', 'fas fa-flower', 2, 1),
('Engagement', 'engagement', 'Engagement ceremony planning and decoration', 'fas fa-ring', 3, 1),
('Reception', 'reception', 'Wedding reception and party arrangements', 'fas fa-glass-cheers', 4, 1),
('Birthday Party', 'birthday-party', 'Birthday celebration planning and decoration', 'fas fa-birthday-cake', 5, 1),
('Anniversary', 'anniversary', 'Anniversary celebration services', 'fas fa-heart', 6, 1),
('Cultural Program', 'cultural-program', 'Cultural event organization and stage setup', 'fas fa-theater-masks', 7, 1),
('Concert', 'concert', 'Concert and musical event management', 'fas fa-music', 8, 1),
('Corporate Event', 'corporate-event', 'Corporate event planning and management', 'fas fa-briefcase', 9, 1),
('Seminar', 'seminar', 'Seminar and workshop organization', 'fas fa-chalkboard-teacher', 10, 1),
('Conference', 'conference', 'Conference planning and execution', 'fas fa-users', 11, 1),
('Award Ceremony', 'award-ceremony', 'Award ceremony planning and stage decoration', 'fas fa-trophy', 12, 1),
('School Program', 'school-program', 'School event organization', 'fas fa-school', 13, 1),
('College Program', 'college-program', 'College event management', 'fas fa-graduation-cap', 14, 1),
('University Program', 'university-program', 'University event planning', 'fas fa-university', 15, 1),
('Religious Event', 'religious-event', 'Religious ceremony planning and decoration', 'fas fa-mosque', 16, 1),
('Picnic', 'picnic', 'Picnic and outdoor event organization', 'fas fa-campground', 17, 1),
('Family Function', 'family-function', 'Family gathering and function planning', 'fas fa-home-heart', 18, 1),
('Decoration Service', 'decoration-service', 'Professional decoration services', 'fas fa-paint-brush', 19, 1),
('Stage Decoration', 'stage-decoration', 'Stage setup and decoration', 'fas fa-podium', 20, 1),
('Custom Event', 'custom-event', 'Customized event planning as per requirement', 'fas fa-star', 21, 1);

-- =====================================================
-- INSERT SERVICES
-- =====================================================

INSERT INTO services (name, slug, description, short_description, base_price, is_active, display_order) VALUES
('Stage Decoration', 'stage-decoration', 'Professional stage decoration with lights and flowers', 'Beautiful stage setup for your special event', 25000.00, 1, 1),
('Sound System', 'sound-system', 'Professional sound system with DJ and lighting', 'High-quality audio system for events', 15000.00, 1, 2),
('Photography', 'photography', 'Professional photography and videography services', 'Capture your precious moments', 30000.00, 1, 3),
('Catering Service', 'catering-service', 'Complete catering service with menu planning', 'Delicious food for your guests', 50000.00, 1, 4),
('Lighting Decoration', 'lighting-decoration', 'LED and traditional lighting arrangements', 'Create perfect ambiance with lights', 20000.00, 1, 5),
('Flower Decoration', 'flower-decoration', 'Fresh flower decoration for venues', 'Beautiful floral arrangements', 15000.00, 1, 6),
('Furniture Rental', 'furniture-rental', 'Chairs, tables, and furniture rental', 'Comfortable seating arrangements', 10000.00, 1, 7),
('Entertainment', 'entertainment', 'Live music, DJ, and entertainment services', 'Keep your guests entertained', 25000.00, 1, 8),
('Venue Management', 'venue-management', 'Complete venue setup and management', 'Professional venue coordination', 20000.00, 1, 9),
('Invitation Cards', 'invitation-cards', 'Custom invitation card design and printing', 'Beautiful invitation designs', 5000.00, 1, 10);

-- =====================================================
-- INSERT PACKAGE CATEGORIES
-- =====================================================

INSERT INTO package_categories (event_category_id, name, slug, description) VALUES
(1, 'Wedding Basic', 'wedding-basic', 'Essential wedding packages'),
(1, 'Wedding Premium', 'wedding-premium', 'Premium wedding packages'),
(1, 'Wedding Luxury', 'wedding-luxury', 'Luxury wedding packages'),
(5, 'Birthday Basic', 'birthday-basic', 'Basic birthday packages'),
(5, 'Birthday Deluxe', 'birthday-deluxe', 'Deluxe birthday packages'),
(9, 'Corporate Basic', 'corporate-basic', 'Basic corporate packages'),
(9, 'Corporate Premium', 'corporate-premium', 'Premium corporate packages');

-- =====================================================
-- INSERT PACKAGES
-- =====================================================

INSERT INTO packages (event_category_id, package_category_id, name, slug, description, short_description, price, discounted_price, features, included_services, duration_hours, max_guests, is_featured, is_active, display_order) VALUES
(1, 1, 'Wedding Silver Package', 'wedding-silver', 'Complete wedding decoration and planning for small to medium weddings', 'Perfect for intimate wedding ceremonies', 150000.00, 135000.00, 
'["Stage Decoration", "Basic Sound System", "Flower Decoration", "Chair Arrangements", "Welcome Gate", "Walkway Decoration"]', 
'["Stage Decoration", "Sound System", "Flower Decoration", "Furniture Rental"]', 
8, 300, 0, 1, 1),

(1, 2, 'Wedding Gold Package', 'wedding-gold', 'Premium wedding package with photography and enhanced decorations', 'Popular choice for grand weddings', 250000.00, 225000.00, 
'["Premium Stage Decoration", "Professional Sound System", "Flower Decoration", "Lighting Decoration", "Photography & Videography", "Furniture", "Catering Support", "Welcome Gate", "Mehedi Stage"]', 
'["Stage Decoration", "Sound System", "Photography", "Lighting Decoration", "Flower Decoration", "Furniture Rental"]', 
12, 500, 1, 1, 2),

(1, 3, 'Wedding Platinum Package', 'wedding-platinum', 'Luxury all-inclusive wedding package with premium services', 'The ultimate wedding experience', 500000.00, 450000.00, 
'["Luxury Stage Decoration", "Premium Sound & DJ", "Professional Photography Team", "Cinematic Videography", "LED Wall", "Complete Lighting", "Flower Decoration", "Catering Management", "Furniture Premium", "Entertainment", "Welcome Gate Premium", "Car Decoration", "Bridal Room Setup"]', 
'["Stage Decoration", "Sound System", "Photography", "Catering Service", "Lighting Decoration", "Flower Decoration", "Furniture Rental", "Entertainment", "Venue Management"]', 
24, 1000, 1, 1, 3),

(2, NULL, 'Gaye Holud Special Package', 'gaye-holud-special', 'Traditional Gaye Holud decoration with stage and seating', 'Create memorable Gaye Holud moments', 80000.00, 72000.00, 
'["Traditional Stage Decoration", "Flower Decoration", "Yellow Theme Setup", "Seating Arrangement", "Welcome Area", "Photography"]', 
'["Stage Decoration", "Flower Decoration", "Photography", "Furniture Rental"]', 
6, 200, 1, 1, 4),

(5, 4, 'Birthday Basic Package', 'birthday-basic', 'Simple birthday decoration for kids and adults', 'Make birthdays special', 15000.00, 13500.00, 
'["Balloon Decoration", "Birthday Banner", "Cake Table Setup", "Photo Corner"]', 
'["Decoration Service"]', 
4, 50, 0, 1, 5),

(5, 5, 'Birthday Premium Package', 'birthday-premium', 'Complete birthday party arrangement with entertainment', 'Ultimate birthday celebration', 35000.00, 31500.00, 
'["Theme Decoration", "Balloon Arch", "Stage Setup", "Photo Booth", "Sound System", "Entertainment", "Cake Table Premium", "Furniture"]', 
'["Decoration Service", "Sound System", "Entertainment", "Furniture Rental"]', 
6, 100, 1, 1, 6),

(9, 6, 'Corporate Basic Package', 'corporate-basic', 'Professional corporate event setup for seminars and meetings', 'Professional corporate solutions', 50000.00, 45000.00, 
'["Stage Setup", "Podium", "Sound System", "Projection Screen", "Seating Arrangement", "Registration Desk"]', 
'["Stage Decoration", "Sound System", "Furniture Rental", "Venue Management"]', 
8, 200, 0, 1, 7),

(9, 7, 'Corporate Premium Package', 'corporate-premium', 'Complete corporate event management with full services', 'Excellence in corporate events', 120000.00, 108000.00, 
'["Premium Stage Setup", "Professional Sound & Lights", "LED Screen", "Conference Setup", "VIP Lounge", "Catering Support", "Photography", "Registration Management"]', 
'["Stage Decoration", "Sound System", "Lighting Decoration", "Photography", "Catering Service", "Furniture Rental", "Venue Management"]', 
12, 500, 1, 1, 8);

-- =====================================================
-- INSERT PACKAGE SERVICES RELATIONSHIPS
-- =====================================================

INSERT INTO package_services (package_id, service_id, quantity) VALUES
(1, 1, 1), (1, 2, 1), (1, 6, 1), (1, 7, 1),
(2, 1, 1), (2, 2, 1), (2, 3, 1), (2, 5, 1), (2, 6, 1), (2, 7, 1),
(3, 1, 1), (3, 2, 1), (3, 3, 1), (3, 4, 1), (3, 5, 1), (3, 6, 1), (3, 7, 1), (3, 8, 1), (3, 9, 1),
(4, 1, 1), (4, 3, 1), (4, 6, 1), (4, 7, 1),
(5, 1, 1),
(6, 1, 1), (6, 2, 1), (6, 7, 1), (6, 8, 1),
(7, 1, 1), (7, 2, 1), (7, 7, 1), (7, 9, 1),
(8, 1, 1), (8, 2, 1), (8, 3, 1), (8, 4, 1), (8, 5, 1), (8, 7, 1), (8, 9, 1);

-- =====================================================
-- INSERT VENDORS
-- =====================================================

INSERT INTO vendors (name, company_name, category, phone, email, services_provided, status) VALUES
('Rahim Caterers', 'Rahim Food Services', 'Catering', '+880 1711-666666', 'rahim@catering.com', 'Food catering for all types of events', 'active'),
('Light & Sound BD', 'Light & Sound Bangladesh', 'Sound & Lighting', '+880 1811-777777', 'info@lightsound.com', 'Professional sound systems and lighting', 'active'),
('Flower World', 'Flower World Decoration', 'Flowers', '+880 1911-888888', 'contact@flowerworld.com', 'Fresh flower supply and decoration', 'active'),
('Photo Studio Pro', 'Professional Photo Studio', 'Photography', '+880 1711-999999', 'info@photostudio.com', 'Wedding and event photography', 'active'),
('Furniture Rental BD', 'BD Furniture Rental', 'Furniture', '+880 1811-000000', 'rental@furniture.com', 'Event furniture rental services', 'active');

-- =====================================================
-- INSERT SETTINGS
-- =====================================================

INSERT INTO settings (setting_key, setting_value, setting_type, setting_group, description) VALUES
('site_name', 'Shrabon Decorator & Event Management', 'text', 'general', 'Website name'),
('site_email', 'info@shrabonevent.com', 'email', 'general', 'Contact email'),
('site_phone', '+880 1712-345678', 'text', 'general', 'Contact phone'),
('site_address', 'House 25, Road 12, Dhanmondi, Dhaka-1209', 'text', 'general', 'Business address'),
('whatsapp_number', '+8801712345678', 'text', 'general', 'WhatsApp business number'),
('facebook_url', 'https://facebook.com/shrabonevent', 'url', 'social', 'Facebook page URL'),
('instagram_url', 'https://instagram.com/shrabonevent', 'url', 'social', 'Instagram profile URL'),
('currency_symbol', '৳', 'text', 'payment', 'Currency symbol'),
('currency_code', 'BDT', 'text', 'payment', 'Currency code'),
('tax_percentage', '0', 'number', 'payment', 'Tax percentage'),
('advance_payment_percentage', '30', 'number', 'payment', 'Default advance payment percentage'),
('booking_terms', 'Terms and conditions for booking services', 'textarea', 'booking', 'Booking terms and conditions'),
('cancellation_policy', 'Cancellation policy details', 'textarea', 'booking', 'Cancellation policy'),
('working_hours', 'Saturday to Thursday: 10:00 AM - 8:00 PM', 'text', 'general', 'Business working hours');

-- =====================================================
-- INSERT EMAIL TEMPLATES
-- =====================================================

INSERT INTO email_templates (name, subject, body, variables, description, is_active) VALUES
('booking_confirmation', 'Booking Confirmation - {booking_number}', 
'Dear {client_name},\n\nYour booking has been confirmed.\n\nBooking Number: {booking_number}\nEvent Date: {event_date}\nPackage: {package_name}\nTotal Amount: {total_amount}\n\nThank you for choosing Shrabon Decorator & Event Management.',
'["booking_number", "client_name", "event_date", "package_name", "total_amount"]',
'Booking confirmation email template', 1),

('payment_received', 'Payment Received - {payment_number}', 
'Dear {client_name},\n\nWe have received your payment.\n\nPayment Amount: {payment_amount}\nPayment Method: {payment_method}\nReceipt Number: {receipt_number}\n\nThank you.',
'["client_name", "payment_amount", "payment_method", "receipt_number"]',
'Payment confirmation email template', 1),

('booking_reminder', 'Event Reminder - {event_name}', 
'Dear {client_name},\n\nThis is a reminder for your upcoming event.\n\nEvent: {event_name}\nDate: {event_date}\nVenue: {venue_name}\n\nOur team is prepared to make your event memorable.',
'["client_name", "event_name", "event_date", "venue_name"]',
'Event reminder email template', 1);

-- =====================================================
-- SAMPLE BOOKINGS (Optional for testing)
-- =====================================================

INSERT INTO bookings (booking_number, client_id, package_id, event_category_id, event_name, event_date, event_time, venue_name, venue_address, venue_city, expected_guests, total_amount, final_amount, advance_amount, paid_amount, due_amount, status, assigned_staff_id) VALUES
('BK2024001', 1, 2, 1, 'Anika & Rafiq Wedding', '2024-12-15', '18:00:00', 'The Grand Palace', 'Plot 45, Gulshan Avenue, Gulshan-2', 'Dhaka', 450, 250000.00, 225000.00, 67500.00, 67500.00, 157500.00, 'approved', 1),
('BK2024002', 2, 6, 5, 'Fahim 30th Birthday Celebration', '2024-11-20', '19:00:00', 'Home Venue', 'Flat 3A, Green Avenue, Gulshan', 'Dhaka', 80, 35000.00, 31500.00, 9450.00, 9450.00, 22050.00, 'processing', 2);

-- =====================================================
-- SAMPLE PAYMENTS
-- =====================================================

INSERT INTO payments (payment_number, booking_id, client_id, amount, payment_type, payment_method, transaction_id, payment_date, payment_status, received_by) VALUES
('PAY2024001', 1, 1, 67500.00, 'advance', 'bank_transfer', 'TXN123456789', '2024-10-15', 'completed', 1),
('PAY2024002', 2, 2, 9450.00, 'advance', 'cash', NULL, '2024-10-20', 'completed', 1);

-- =====================================================
-- SAMPLE TESTIMONIALS
-- =====================================================

INSERT INTO testimonials (client_name, event_type, rating, review, is_approved, is_featured) VALUES
('Anika Islam', 'Wedding', 5, 'Excellent service! The team made our wedding day absolutely perfect. The decoration was stunning and everything was well organized.', 1, 1),
('Rafiq Hassan', 'Corporate Event', 5, 'Very professional team. They handled our corporate event smoothly. Highly recommended for business events.', 1, 1),
('Sadia Ahmed', 'Birthday Party', 4, 'Great decoration and good coordination. Kids enjoyed a lot. Will definitely book again.', 1, 0);
