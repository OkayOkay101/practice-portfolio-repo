-- Create the catbreeds table
CREATE TABLE IF NOT EXISTS catbreeds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_th VARCHAR(255) NOT NULL,
    name_en VARCHAR(255) NOT NULL,
    description TEXT,
    characteristics TEXT,
    care_instructions TEXT,
    image_url VARCHAR(255),
    is_visible TINYINT(1) DEFAULT 1
);

-- Insert data into catbreeds table
INSERT INTO catbreeds (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible) VALUES
('แมววิเชียรมาศ', 'Siamese', 
 'แมวไทยโบราณ มีขนสั้น สีครีม ตาสีฟ้า มีจุดสีน้ำตาลเข้มที่หู หน้า เท้า และหาง',
 'ฉลาด ขี้เล่น ชอบสังคมและพูดมาก', 
 'ควรให้อาหารที่มีโปรตีนสูงและดูแลสุขภาพช่องปาก', 
 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Siam_lilacpoint.jpg/250px-Siam_lilacpoint.jpg', 
 1),

('แมวเปอร์เซีย', 'Persian', 
 'แมวขนยาว มีหน้าแบนและจมูกสั้น ตาโตขนฟูและอ่อนโยน', 
 'อ่อนโยน รักสงบ ไม่ค่อยซุกซน', 
 'ต้องแปรงขนทุกวันเพื่อป้องกันขนพันกัน', 
 'https://upload.wikimedia.org/wikipedia/commons/6/60/Persian_Cat.jpg', 
 1),

('แมวเมนคูน', 'Maine Coon', 
 'แมวพันธุ์ใหญ่ ขนหนา อ่อนโยนและเป็นมิตร', 
 'รักเจ้าของ ฉลาด และเข้ากับสัตว์อื่นได้ดี', 
 'ต้องแปรงขนเป็นประจำ และให้อาหารที่เหมาะสมสำหรับแมวขนาดใหญ่', 
 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Maine_Coon_kitten_blue_tabby.jpg/250px-Maine_Coon_kitten_blue_tabby.jpg', 
 1),

('แมวสฟิงซ์', 'Sphynx', 
 'แมวไร้ขน ผิวหนังมีรอยย่นและนุ่ม', 
 'ขี้อ้อน รักเจ้าของมาก และต้องการความอบอุ่น', 
 'ต้องเช็ดตัวเป็นประจำเพราะไม่มีขนช่วยดูดซับน้ำมันจากผิวหนัง', 
 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8c/Sphynx_cat_Feb_2011.jpg/250px-Sphynx_cat_Feb_2011.jpg', 
 1);
