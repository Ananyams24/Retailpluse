-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2025 at 04:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sdms2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(32) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@123', '2025-02-12 09:10:52'),
(2, 'mohan', '1aa79deaf05f0fe00a5d46b88145db92', '2025-02-12 03:40:52');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('published','draft') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `content`, `image`, `created_at`, `status`) VALUES
(14, '10 Smart Shopping Tips Every Customer Should Know', 'Shopping is fun—but let’s be honest, it can also be overwhelming. With so many brands, sales, and choices around, making the right purchase isn’t always easy. Whether you’re shopping online or in-store, these 10 smart shopping tips will help you save money, avoid stress, and get the best value for your money.\r\n\r\n1. Make a Shopping List\r\n\r\nImpulse buying is the biggest budget killer. Write down what you really need before you start shopping. Sticking to a list keeps you focused and prevents overspending.\r\n\r\n2. Set a Budget\r\n\r\nKnow your spending limit before you hit the store or open that shopping app. A clear budget helps you shop smarter and keeps you from regretting purchases later.\r\n\r\n3. Compare Prices Before Buying\r\n\r\nNever buy the first thing you see. Use price comparison websites, check online reviews, and look for discount codes. A quick search can often save you a lot of money.\r\n\r\n4. Look for Quality, Not Just Price\r\n\r\nCheaper isn’t always better. Sometimes spending a little more means the product lasts longer, giving you better value in the long run.\r\n\r\n5. Take Advantage of Loyalty Programs\r\n\r\nMany stores offer rewards, cashback, or points systems. Signing up can give you special discounts and perks every time you shop.\r\n\r\n6. Shop During Sales—but Be Smart\r\n\r\nSeasonal sales, clearance events, and festive offers can be great—but only if you’re buying things you actually need. Don’t get carried away by flashy “50% OFF” signs.\r\n\r\n7. Read Product Reviews\r\n\r\nCustomer reviews give you real insight into quality and performance. They can help you avoid wasting money on products that don’t deliver.\r\n\r\n8. Don’t Be Afraid to Ask for Help\r\n\r\nIn physical stores, sales associates can guide you to better deals or suggest alternatives. Online, live chat support can often help you find the right product faster.\r\n\r\n9. Know the Return & Exchange Policy\r\n\r\nBefore you buy, check the store’s return policy. This way, if the product doesn’t work for you, you won’t be stuck with it.\r\n\r\n10. Shop with a Purpose\r\n\r\nThe smartest shoppers don’t just buy—they shop with intention. Think about why you’re buying something and how it fits into your lifestyle. If it doesn’t add value, skip it.\r\n\r\nFinal Thoughts\r\n\r\nSmart shopping isn’t about spending the least—it’s about getting the most value for your money. By following these tips, you’ll make better decisions, enjoy your shopping experience, and feel confident about every purchase.', '1757225144_idea.jpg', '2025-09-07 11:03:33', 'published'),
(15, 'Why Shopping Local is the Future of Retail', 'Why Shopping Local is the Future of Retail\r\n\r\nIn today’s fast-paced world, online giants and big-box stores seem to dominate the shopping scene. But something exciting is happening—local shopping is making a powerful comeback. More and more customers are realizing the benefits of supporting small, neighborhood businesses. Here’s why shopping local is not just a trend, but the future of retail.\r\n\r\n1. Strengthening the Local Economy\r\n\r\nEvery dollar spent at a local shop has a bigger impact on your community than money spent at national chains. Local businesses hire local workers, use nearby suppliers, and keep profits in the community. When you shop local, you’re helping your town thrive.\r\n\r\n2. Personalized Customer Experience\r\n\r\nUnlike large retailers, local shops know their customers by name. They offer personalized recommendations, tailored services, and a friendly touch that big corporations can’t replicate. Shopping local feels more human and connected.\r\n\r\n3. Unique and High-Quality Products\r\n\r\nLocal retailers often sell handmade, carefully sourced, or unique items you won’t find in chain stores. This gives you the chance to buy something truly special and one-of-a-kind.\r\n\r\n4. Better Sustainability\r\n\r\nLocal shopping usually means a smaller carbon footprint. Products travel shorter distances, packaging is often eco-friendlier, and many small businesses prioritize sustainable practices. Supporting them means supporting a greener planet.\r\n\r\n5. Building Stronger Communities\r\n\r\nShopping local isn’t just about products—it’s about people. Local stores often host events, support charities, and contribute to the cultural fabric of a neighborhood. By shopping locally, you help build a stronger, more connected community.\r\n\r\n6. Keeping Retail Diverse\r\n\r\nWhen small businesses thrive, retail stays diverse and interesting. Imagine a world where only big chains exist—boring, right? Local stores bring creativity, variety, and character to the shopping experience.\r\n\r\n7. Future-Proofing Retail\r\n\r\nConsumers are craving authenticity, sustainability, and meaningful connections. That’s why local shopping is perfectly positioned to lead the future of retail. The focus is shifting from cheap and fast to meaningful and valuable—and local businesses deliver exactly that.\r\n\r\nFinal Thoughts\r\n\r\nShopping local isn’t just about buying—it’s about investing in your community, supporting sustainability, and shaping the future of retail. Next time you need something, consider visiting a local store. You’ll get more than just a product—you’ll be part of a positive movement that keeps neighborhoods alive and thriving.', '1757223344_view-cartoon-character-shopping.jpg', '2025-09-07 11:05:44', 'published'),
(16, '“The Ultimate Guide to Stress-Free Shopping”', 'The Ultimate Guide to Stress-Free Shopping\r\n\r\nFor many people, shopping is meant to be fun—but sometimes it turns into a stressful experience. Long lines, crowded stores, endless choices, and even online checkout hassles can take the joy out of it. The good news? With the right approach, shopping can be simple, enjoyable, and stress-free. Here’s your ultimate guide to making every shopping trip a breeze.', '1757225047_12371454_4969145.jpg', '2025-09-07 11:08:53', 'published'),
(17, '“Online vs. In-Store: Which Shopping Experience Wins?', 'Shopping today isn’t what it used to be. With just a few taps, you can order anything from groceries to gadgets without leaving your couch. At the same time, physical stores continue to attract people who love the in-person experience. So, which is better—online shopping or in-store shopping? Let’s break down the pros and cons of each to see which experience really comes out on top. \r\n\r\n1. Online shopping is available 24/7. Whether it’s midnight or early morning, you can browse and buy without worrying about store hours.\r\n2. From international brands to niche products, online shopping gives you access to an almost unlimited marketplace. If you can think of it, you can probably find it                                   online.\r\n3.  A few clicks let you compare prices across multiple websites, helping you find the best deal in seconds.\r\n4.  Your purchases arrive right at your door—no carrying heavy bags or standing in long checkout lines.\r\n      The Downside? Shipping delays, return hassles, and not being able to see or feel products before buying.\r\n\r\nThere’s no one-size-fits-all answer—the winning shopping experience depends on what you value most. For some, it’s the thrill of browsing aisles; for others, it’s the ease of a one-click checkout. In the end, the smartest shoppers know how to use both to their advantage.', '1757225493_online.jpg', '2025-09-07 11:41:33', 'published'),
(18, '“How to Save Big With Our Seasonal Offers”', 'Seasonal sales are one of the best times to shop smart and enjoy big savings. Every season brings new collections, festive celebrations, and fresh opportunities to update your lifestyle without stretching your budget. Shopping during these special promotions allows you to pick up high-quality products at much lower prices, making it the perfect moment to treat yourself and your loved ones.\r\n\r\nThe key to making the most of seasonal offers is planning ahead. Think about the products you’ll need in the coming months—whether it’s clothing for a weather change, festive décor, or everyday essentials—and grab them while the discounts are at their peak. Shopping early also gives you access to the best variety, ensuring you don’t miss out on popular items that tend to sell quickly.\r\n\r\nAnother great way to save is by exploring bundle deals and clearance sections. Seasonal sales often include promotions where buying in sets gives you better value than purchasing items individually. End-of-season clearance, in particular, is the perfect opportunity to stock up for the year ahead—you’ll thank yourself later when you already have what you need at a fraction of the cost.\r\n\r\nOur seasonal offers are designed not just to help you save, but also to bring you reliable, high-quality products that last. By combining affordability with value, we make sure you don’t have to compromise. Plus, our loyalty members and social media followers often get early access to the best deals, so staying connected ensures you never miss out on extra perks.\r\n\r\nAt the end of the day, shopping seasonal offers isn’t just about spending less—it’s about shopping smarter. With thoughtful planning and a little timing, you can enjoy unbeatable prices while filling your home, wardrobe, or gift list with items you’ll truly love. Don’t wait too long—our seasonal deals are here for a limited time, and once they’re gone, they’re gone!', '1757225847_7ac7bc4c-2882-41e4-a842-426345bc3a13.jpg', '2025-09-07 11:47:27', 'published'),
(19, '“Behind the Scenes: How We Choose Products for Our Store”', 'Every product on our shelves has a story. When you walk into our store, you don’t just see random items—you see carefully selected pieces chosen with our customers in mind. Behind the scenes, a lot of thought, research, and passion goes into deciding what makes it to our collection.\r\n\r\nThe process starts with understanding what our customers truly want. We listen to feedback, pay attention to shopping trends, and study what people are looking for during different times of the year. This helps us make sure our store feels fresh, relevant, and aligned with your needs.\r\n\r\nQuality is always a top priority. We carefully evaluate each product, looking at how well it’s made, how durable it is, and whether it offers real value. We believe that shopping should never mean compromising, which is why we avoid stocking items that don’t meet our standards.\r\n\r\nWe also look for products that bring something special—whether it’s unique design, everyday practicality, or innovative features. Our goal is to create a mix that balances essentials with exciting finds, so every visit to our store feels both useful and inspiring.\r\n\r\nAnother part of the process is building relationships with trusted suppliers and brands. We work closely with partners who share our values, from ethical sourcing to fair pricing. This ensures that the products you buy from us aren’t just good for you, but also good for the community and the environment.\r\n\r\nAt the end of the day, our product selection is guided by one question: Will our customers love this? If the answer is yes, then it earns a place on our shelves. Choosing products is more than just stocking items—it’s about curating an experience that makes shopping with us enjoyable, reliable, and worthwhile.', '1757225999_rr.jpg', '2025-09-07 11:49:59', 'published'),
(20, '.', '“Unbeatable Black Friday Deals You Can’t Miss at Our Store”\r\n\r\nBlack Friday is finally here, and with it comes the most exciting shopping event of the year. At our store, we’ve pulled out all the stops to bring you unbeatable deals you simply can’t miss. Whether you’re shopping for yourself, getting a head start on holiday gifts, or upgrading your everyday essentials, this is your chance to grab the best products at prices you’ll love.\r\n\r\nThis year’s Black Friday sale is bigger and better than ever. From massive discounts on customer favorites to exclusive offers on new arrivals, we’ve designed our deals to give you maximum savings without compromising on quality. You’ll find incredible markdowns across a wide range of categories, making it the perfect time to stock up on must-haves or finally treat yourself to that item you’ve had your eye on.\r\n\r\nBut remember—Black Friday deals are limited, and once they’re gone, they’re gone. To get the best selection, we recommend shopping early. Popular products sell out quickly, and our special bundles and limited-edition items won’t be around for long.\r\n\r\nWe’ve also made shopping easier than ever this year. Whether you prefer browsing in-store to experience the excitement firsthand or shopping online from the comfort of home, our Black Friday discounts are available to you. Plus, loyalty members will enjoy exclusive early access and additional rewards, so if you haven’t joined yet, now’s the perfect time.\r\n\r\nAt the heart of it, Black Friday is about more than just shopping—it’s about getting incredible value and making your holiday season brighter. With our unbeatable deals, you can check off your wish list, surprise loved ones with thoughtful gifts, and save money all at the same time.\r\n\r\nDon’t wait—our Black Friday event is only here for a short time, and these deals won’t last. Visit us today and discover why our Black Friday sale is one you won’t want to miss.', '1757226353_black_friday_1_09.jpg', '2025-09-07 11:52:28', 'published'),
(21, '“Click or Visit: Finding the Right Shopping Style for You”', 'Shopping today comes with choices we never had before. Some people love the convenience of clicking a button and having items delivered straight to their doorstep, while others still enjoy the traditional experience of browsing aisles, touching products, and walking out of the store with a bag in hand. Both online and in-store shopping have their advantages—and the right style for you depends on your lifestyle, preferences, and what you’re shopping for.\r\n\r\nFor those who live busy lives or prefer variety, online shopping offers endless options at any time of the day. It’s perfect for comparing prices, exploring brands, and finding items that may not be available locally. With quick delivery and easy checkout, it’s no surprise that online shopping has become a favorite for tech-savvy, on-the-go customers.\r\n\r\nOn the other hand, visiting a physical store gives you something no website can replicate—the chance to see, feel, and try products before making a decision. There’s a certain satisfaction in knowing exactly what you’re getting, and nothing beats the instant gratification of taking your purchase home the same day. In-store shopping also provides a more personal experience, where staff can answer questions, offer advice, and make tailored recommendations.\r\n\r\nThe good news is you don’t have to choose just one. More and more retailers are blending the two experiences, giving you the flexibility to shop online and pick up in-store, or even return items across both channels. This hybrid approach combines the speed and convenience of technology with the trust and human connection of traditional shopping.\r\n\r\nUltimately, the best shopping style is the one that works for you. Maybe you enjoy the thrill of hunting for bargains online, or maybe you love the social experience of strolling through the store with a friend. However you choose to shop, the important thing is that it feels easy, enjoyable, and suited to your needs.', '1757226461_198045909_50f428a1-46ea-461f-8d30-32bcc5fdcfba.jpg', '2025-09-07 11:57:41', 'published'),
(22, '🥳 Let’s Keep the Fun Going—Join Us on Instagram!', 'Love the vibes here? 🎉\r\nThere’s even more waiting for you on Instagram.\r\n\r\n✨ Behind-the-Scenes Moments – Sneak peeks of new arrivals and exclusive events.\r\n🤝 Community Connections – Meet other awesome customers and share your own style.\r\n🎁 Surprise Giveaways & Flash Deals – Because who doesn’t love a treat?\r\n\r\n👉 Follow us now and be part of the family:\r\n@_retail_pulse_\r\nhttps://www.instagram.com/_retail_pulse_/', '1758463661_lg.png', '2025-09-21 19:37:41', 'published');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `shop_owner_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `shop_owner_id`, `product_id`, `quantity`, `price`, `added_at`) VALUES
(85, 19, 38, 1, 0.00, '2025-05-22 14:53:16'),
(150, 23, 50, 1, 0.00, '2025-08-25 07:25:12');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `visible` enum('hidden','visible') NOT NULL DEFAULT 'visible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `visible`) VALUES
(34, 'Atta, Rice & Dal', 'Staple essentials for every household. Shop premium quality wheat flour (atta), a variety of nutritious dals, and aromatic rice. Perfect for daily cooking and traditional Indian meals.', '1746787840_Atta, Rice & Dal.png', 'visible'),
(41, 'Bakery & Biscuits', 'Biscuits', '1746789559_Bakery & Biscuits.png', 'visible'),
(42, 'Breakfast & Instant Food', 'Start your day right with our wide range of breakfast and instant food options! From quick-cooking oats and ready-to-eat cereals to noodles, upma mixes, and pancake batters, we’ve got everything you need for a delicious and hassle-free meal. Perfect for busy mornings and snack cravings!', '1746790225_Breakfast & Instant Food.png', 'visible'),
(43, 'Chicken, Meat & Fish', 'Choose from a variety of cuts, marinated options, and seafood ready to cook or grill', '1746790302_Chicken, Meat & Fish.png', 'visible'),
(44, 'Cleaning Essentials', 'Cleaning', '1746790325_Cleaning Essentials.png', 'visible'),
(45, 'Cold Drinks & Juices', 'Refreshing cold drinks and natural fruit juices to keep you cool and energized—perfect for every season and occasion.', '1746790365_Cold Drinks & Juices.png', 'visible'),
(46, 'Dairy, Bread & Eggs', 'perfect for breakfast, baking, and daily meals', '1746790439_Dairy, Bread & Eggs.png', 'visible'),
(47, 'Fruits & Vegetables', 'Fruits & Vegetables: Fresh, seasonal produce packed with flavor and nutrients for healthy everyday meals', '1746790481_Fruits & Vegetables.png', 'visible'),
(48, 'Home & Office', 'Home & Office: Essentials and supplies for a comfortable, organized, and efficient living or working space.', '1746790534_Home & Office.png', 'visible'),
(49, 'Masala, Oil & More', 'masala, garam masala .....................', '1746790570_Masala, Oil & More.png', 'visible'),
(50, 'Organic & Healthy Living', 'Natural, eco-friendly products to support a balanced and sustainable lifestyle.', '1746790600_Organic & Healthy Living.png', 'visible'),
(51, 'paan corner', '', '1746790617_paan corner.png', 'hidden'),
(52, 'Personal Care', 'Personal Care: Everyday essentials for hygiene, grooming, and self-care to help you look and feel your best.', '1746790650_Personal Care.png', 'visible'),
(53, 'Pet Care', 'Everything your pets need—from food and grooming to toys and health essentials—for a happy, healthy life.', '1746790732_Pet Care.png', 'visible'),
(55, 'Sauces & Spreads', 'Sauces & Spreads', '1746790781_Sauces & Spreads.png', 'visible'),
(56, 'Sweet Tooth', 'sweet and ice', '1747907457_Sweet Tooth.png', 'visible'),
(57, 'Tea, Coffe & Health Drink', 'Tea, Coffe', '1747907509_Tea, Coffe & Health Drink.png', 'visible'),
(58, 'Snacks & Munchies', 'Snacks', '1747907676_Snacks & Munchies.png', 'visible'),
(59, 'not', 'not', '1751728190_27691.jpg', 'hidden'),
(61, 'Baby Care', 'The Baby Care category includes a wide range of products designed to cater to the health, hygiene, and comfort of infants and toddlers. From gentle skincare and bathing essentials to feeding accessories and diapers, these products are carefully selected to ensure safety, quality, and the well-being of your little ones. Our Baby Care range features trusted brands and organic options to support the delicate needs of babies at every stage.', '1756190234_Baby Care.png', 'visible');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `submitted_at`, `is_read`) VALUES
(13, 'kaushik kaushh', 'kaushkaushik1@gmail.com', 'hj', '2025-05-17 10:59:05', 1),
(14, 'name', 'tv@gmail.com', 'naming', '2025-05-31 15:02:38', 1),
(15, 'Emma Carter', 'emma.carter92@example.com', 'Hello, I have a question about your service.', '2025-05-31 17:02:31', 0),
(16, 'Liam Turner', 'liam.turner55@example.net', 'Can I get more details about the product?', '2025-05-31 17:02:31', 0),
(17, 'Olivia Scott', 'olivia.scott83@example.org', 'Thanks for the quick response!', '2025-05-31 17:02:31', 0),
(18, 'Noah Miller', 'noah.miller@example.com', 'What are the delivery charges?', '2025-05-31 17:02:31', 0),
(19, 'Ava King', 'ava.king@example.net', 'Please update me about my order.', '2025-05-31 17:02:31', 0),
(20, 'Ethan Hill', 'ethan.hill22@example.org', 'I am interested in bulk purchase.', '2025-05-31 17:02:31', 0),
(21, 'Sophia Green', 'sophia.green88@example.com', 'Do you have a return policy?', '2025-05-31 17:02:31', 0),
(22, 'Lucas Adams', 'lucas.adams@example.net', 'Thanks, I received the product!', '2025-05-31 17:02:31', 0),
(23, 'Mia Nelson', 'mia.nelson@example.org', 'Could you send me the invoice again?', '2025-05-31 17:02:31', 1),
(24, 'James Baker', 'james.baker@example.com', 'I would like to change my address.', '2025-05-31 17:02:31', 0),
(25, 'Charlotte Moore', 'charlotte.moore@example.net', 'How do I track my shipment?', '2025-05-31 17:02:31', 0),
(26, 'Benjamin Reed', 'ben.reed@example.org', 'Excellent customer support!', '2025-05-31 17:02:31', 0),
(27, 'Amelia Brooks', 'amelia.brooks@example.com', 'Can I reschedule the delivery?', '2025-05-31 17:02:31', 0),
(28, 'Henry Evans', 'henry.evans@example.net', 'Thank you for the offer.', '2025-05-31 17:02:31', 0),
(29, 'Harper Morgan', 'harper.morgan@example.org', 'I forgot my account password.', '2025-05-31 17:02:31', 0),
(30, 'Alexander Bell', 'alex.bell@example.com', 'How do I unsubscribe?', '2025-05-31 17:02:31', 0),
(31, 'Evelyn Ward', 'evelyn.ward@example.net', 'Great website layout!', '2025-05-31 17:02:31', 0),
(32, 'Daniel Price', 'daniel.price@example.org', 'Can I pay by cash?', '2025-05-31 17:02:31', 0),
(33, 'Ella James', 'ella.james@example.com', 'Looking forward to the next sale.', '2025-05-31 17:02:31', 0),
(34, 'Matthew Ross', 'matt.ross@example.net', 'I need a quote for 10 units.', '2025-05-31 17:02:31', 0),
(35, 'Emma Carter', 'emma.carter92@example.com', 'Hello, I have a question about your service.', '2025-05-31 17:02:31', 0),
(36, 'Liam Turner', 'liam.turner55@example.net', 'Can I get more details about the product?', '2025-05-31 17:02:31', 0),
(37, 'Olivia Scott', 'olivia.scott83@example.org', 'Thanks for the quick response!', '2025-05-31 17:02:31', 0),
(38, 'Noah Miller', 'noah.miller@example.com', 'What are the delivery charges?', '2025-05-31 17:02:31', 0),
(39, 'Ava King', 'ava.king@example.net', 'Please update me about my order.', '2025-05-31 17:02:31', 0),
(40, 'Ethan Hill', 'ethan.hill22@example.org', 'I am interested in bulk purchase.', '2025-05-31 17:02:31', 0),
(41, 'Sophia Green', 'sophia.green88@example.com', 'Do you have a return policy?', '2025-05-31 17:02:31', 0),
(42, 'Lucas Adams', 'lucas.adams@example.net', 'Thanks, I received the product!', '2025-05-31 17:02:31', 0),
(43, 'Mia Nelson', 'mia.nelson@example.org', 'Could you send me the invoice again?', '2025-05-31 17:02:31', 0),
(44, 'James Baker', 'james.baker@example.com', 'I would like to change my address.', '2025-05-31 17:02:31', 0),
(45, 'Charlotte Moore', 'charlotte.moore@example.net', 'How do I track my shipment?', '2025-05-31 17:02:31', 0),
(46, 'Benjamin Reed', 'ben.reed@example.org', 'Excellent customer support!', '2025-05-31 17:02:31', 0),
(47, 'Amelia Brooks', 'amelia.brooks@example.com', 'Can I reschedule the delivery?', '2025-05-31 17:02:31', 0),
(48, 'Henry Evans', 'henry.evans@example.net', 'Thank you for the offer.', '2025-05-31 17:02:31', 0),
(49, 'Harper Morgan', 'harper.morgan@example.org', 'I forgot my account password.', '2025-05-31 17:02:31', 0),
(50, 'Alexander Bell', 'alex.bell@example.com', 'How do I unsubscribe?', '2025-05-31 17:02:31', 0),
(51, 'Evelyn Ward', 'evelyn.ward@example.net', 'Great website layout!', '2025-05-31 17:02:31', 0),
(52, 'Daniel Price', 'daniel.price@example.org', 'Can I pay by cash?', '2025-05-31 17:02:31', 0),
(53, 'Ella James', 'ella.james@example.com', 'Looking forward to the next sale.', '2025-05-31 17:02:31', 0),
(54, 'Matthew Ross', 'matt.ross@example.net', 'I need a quote for 10 units.', '2025-05-31 17:02:31', 0),
(55, 'Olivia Bennett', 'olivia.bennett@example.com', 'Is there a user manual available?', '2025-05-31 17:02:31', 0),
(56, 'Jackson Hughes', 'jackson.hughes@example.net', 'Please add more colors.', '2025-05-31 17:02:31', 0),
(57, 'Scarlett Foster', 'scarlett.foster@example.org', 'Loved your fast service!', '2025-05-31 17:02:31', 0),
(58, 'Logan Perez', 'logan.perez@example.com', 'Could you call me back?', '2025-05-31 17:02:31', 0),
(59, 'Chloe Jenkins', 'chloe.jenkins@example.net', 'Do you ship internationally?', '2025-05-31 17:02:31', 0),
(60, 'Aiden Rivera', 'aiden.rivera@example.org', 'Where do I upload my receipt?', '2025-05-31 17:02:31', 0),
(61, 'Grace Coleman', 'grace.coleman@example.com', 'How long is the warranty?', '2025-05-31 17:02:31', 0),
(62, 'Jackson Wood', 'jackson.wood@example.net', 'What’s the exchange process?', '2025-05-31 17:02:31', 0),
(63, 'Riley Bryant', 'riley.bryant@example.org', 'Do you offer cashbacks?', '2025-05-31 17:02:31', 0),
(64, 'Sebastian Hayes', 'seb.hayes@example.com', 'Amazing support!', '2025-05-31 17:02:31', 0),
(65, 'Emily Taylor', 'emily.taylor100@example.org', 'Need a callback for bulk order.', '2025-05-31 17:02:31', 0),
(66, 'William Harris', 'will.harris23@example.net', 'I forgot my password.', '2025-05-31 17:02:31', 0),
(67, 'Zoe Young', 'zoe.young19@example.com', 'When is the next offer?', '2025-05-31 17:02:31', 0),
(68, 'Mason Nelson', 'mason.nelson87@example.net', 'Looking for a special discount.', '2025-05-31 17:02:31', 0),
(69, 'Abigail Lee', 'abigail.lee@example.org', 'Just wanted to say thank you!', '2025-05-31 17:02:31', 0),
(70, 'Olivia Scott', 'olivia.scott83@example.org', 'Thanks for the quick response!', '2025-05-31 17:02:31', 0),
(71, 'Noah Miller', 'noah.miller@example.com', 'What are the delivery charges?', '2025-05-31 17:02:31', 0),
(72, 'Ava King', 'ava.king@example.net', 'Please update me about my order.', '2025-05-31 17:02:31', 0),
(73, 'Ethan Hill', 'ethan.hill22@example.org', 'I am interested in bulk purchase.', '2025-05-31 17:02:31', 0),
(74, 'Sophia Green', 'sophia.green88@example.com', 'Do you have a return policy?', '2025-05-31 17:02:31', 0),
(75, 'Lucas Adams', 'lucas.adams@example.net', 'Thanks, I received the product!', '2025-05-31 17:02:31', 0),
(76, 'Mia Nelson', 'mia.nelson@example.org', 'Could you send me the invoice again?', '2025-05-31 17:02:31', 0),
(77, 'James Baker', 'james.baker@example.com', 'I would like to change my address.', '2025-05-31 17:02:31', 0),
(78, 'Charlotte Moore', 'charlotte.moore@example.net', 'How do I track my shipment?', '2025-05-31 17:02:31', 0),
(79, 'Benjamin Reed', 'ben.reed@example.org', 'Excellent customer support!', '2025-05-31 17:02:31', 0),
(80, 'Amelia Brooks', 'amelia.brooks@example.com', 'Can I reschedule the delivery?', '2025-05-31 17:02:31', 0),
(81, 'Henry Evans', 'henry.evans@example.net', 'Thank you for the offer.', '2025-05-31 17:02:31', 0),
(82, 'Harper Morgan', 'harper.morgan@example.org', 'I forgot my account password.', '2025-05-31 17:02:31', 0),
(83, 'Alexander Bell', 'alex.bell@example.com', 'How do I unsubscribe?', '2025-05-31 17:02:31', 0),
(84, 'Evelyn Ward', 'evelyn.ward@example.net', 'Great website layout!', '2025-05-31 17:02:31', 0),
(85, 'Daniel Price', 'daniel.price@example.org', 'Can I pay by cash?', '2025-05-31 17:02:31', 0),
(86, 'Ella James', 'ella.james@example.com', 'Looking forward to the next sale.', '2025-05-31 17:02:31', 0),
(87, 'Matthew Ross', 'matt.ross@example.net', 'I need a quote for 10 units.', '2025-05-31 17:02:31', 0),
(88, 'Olivia Bennett', 'olivia.bennett@example.com', 'Is there a user manual available?', '2025-05-31 17:02:31', 0),
(89, 'Jackson Hughes', 'jackson.hughes@example.net', 'Please add more colors.', '2025-05-31 17:02:31', 0),
(90, 'Scarlett Foster', 'scarlett.foster@example.org', 'Loved your fast service!', '2025-05-31 17:02:31', 0),
(91, 'Logan Perez', 'logan.perez@example.com', 'Could you call me back?', '2025-05-31 17:02:31', 0),
(92, 'Chloe Jenkins', 'chloe.jenkins@example.net', 'Do you ship internationally?', '2025-05-31 17:02:31', 0),
(93, 'Aiden Rivera', 'aiden.rivera@example.org', 'Where do I upload my receipt?', '2025-05-31 17:02:31', 0),
(94, 'Grace Coleman', 'grace.coleman@example.com', 'How long is the warranty?', '2025-05-31 17:02:31', 0),
(95, 'Jackson Wood', 'jackson.wood@example.net', 'What’s the exchange process?', '2025-05-31 17:02:31', 0),
(96, 'Riley Bryant', 'riley.bryant@example.org', 'Do you offer cashbacks?', '2025-05-31 17:02:31', 0),
(97, 'Sebastian Hayes', 'seb.hayes@example.com', 'Amazing support!', '2025-05-31 17:02:31', 0),
(98, 'Emily Taylor', 'emily.taylor100@example.org', 'Need a callback for bulk order.', '2025-05-31 17:02:31', 0),
(99, 'William Harris', 'will.harris23@example.net', 'I forgot my password.', '2025-05-31 17:02:31', 0),
(100, 'Zoe Young', 'zoe.young19@example.com', 'When is the next offer?', '2025-05-31 17:02:31', 0),
(101, 'Mason Nelson', 'mason.nelson87@example.net', 'Looking for a special discount.', '2025-05-31 17:02:31', 0),
(102, 'Abigail Lee', 'abigail.lee@example.org', 'Just wanted to say thank you!', '2025-05-31 17:02:31', 0),
(103, 'Emma Carter', 'emma.carter92@example.com', 'Hello, I have a question about your service.', '2025-05-31 17:04:23', 0),
(104, 'Liam Turner', 'liam.turner55@example.net', 'Can I get more details about the product?', '2025-05-31 17:04:23', 1),
(105, 'Olivia Scott', 'olivia.scott83@example.org', 'Thanks for the quick response!', '2025-05-31 17:04:23', 0),
(106, 'Noah Miller', 'noah.miller@example.com', 'What are the delivery charges?', '2025-05-31 17:04:23', 0),
(107, 'Ava King', 'ava.king@example.net', 'Please update me about my order.', '2025-05-31 17:04:23', 0),
(108, 'Ethan Hill', 'ethan.hill22@example.org', 'I am interested in bulk purchase.', '2025-05-31 17:04:23', 0),
(109, 'Sophia Green', 'sophia.green88@example.com', 'Do you have a return policy?', '2025-05-31 17:04:23', 1),
(110, 'Lucas Adams', 'lucas.adams@example.net', 'Thanks, I received the product!', '2025-05-31 17:04:23', 0),
(111, 'Mia Nelson', 'mia.nelson@example.org', 'Could you send me the invoice again?', '2025-05-31 17:04:23', 0),
(112, 'James Baker', 'james.baker@example.com', 'I would like to change my address.', '2025-05-31 17:04:23', 0),
(113, 'Charlotte Moore', 'charlotte.moore@example.net', 'How do I track my shipment?', '2025-05-31 17:04:23', 0),
(114, 'Benjamin Reed', 'ben.reed@example.org', 'Excellent customer support!', '2025-05-31 17:04:23', 0),
(115, 'Amelia Brooks', 'amelia.brooks@example.com', 'Can I reschedule the delivery?', '2025-05-31 17:04:23', 0),
(116, 'Henry Evans', 'henry.evans@example.net', 'Thank you for the offer.', '2025-05-31 17:04:23', 0),
(117, 'Harper Morgan', 'harper.morgan@example.org', 'I forgot my account password.', '2025-05-31 17:04:23', 0),
(118, 'Alexander Bell', 'alex.bell@example.com', 'How do I unsubscribe?', '2025-05-31 17:04:23', 0),
(119, 'Evelyn Ward', 'evelyn.ward@example.net', 'Great website layout!', '2025-05-31 17:04:23', 0),
(120, 'Daniel Price', 'daniel.price@example.org', 'Can I pay by cash?', '2025-05-31 17:04:23', 0),
(121, 'Ella James', 'ella.james@example.com', 'Looking forward to the next sale.', '2025-05-31 17:04:23', 0),
(122, 'Matthew Ross', 'matt.ross@example.net', 'I need a quote for 10 units.', '2025-05-31 17:04:23', 0),
(123, 'Olivia Bennett', 'olivia.bennett@example.com', 'Is there a user manual available?', '2025-05-31 17:04:23', 0),
(124, 'Jackson Hughes', 'jackson.hughes@example.net', 'Please add more colors.', '2025-05-31 17:04:23', 0),
(125, 'Scarlett Foster', 'scarlett.foster@example.org', 'Loved your fast service!', '2025-05-31 17:04:23', 0),
(126, 'Logan Perez', 'logan.perez@example.com', 'Could you call me back?', '2025-05-31 17:04:23', 0),
(127, 'Chloe Jenkins', 'chloe.jenkins@example.net', 'Do you ship internationally?', '2025-05-31 17:04:23', 0),
(128, 'Aiden Rivera', 'aiden.rivera@example.org', 'Where do I upload my receipt?', '2025-05-31 17:04:23', 0),
(129, 'Grace Coleman', 'grace.coleman@example.com', 'How long is the warranty?', '2025-05-31 17:04:23', 0),
(130, 'Jackson Wood', 'jackson.wood@example.net', 'What’s the exchange process?', '2025-05-31 17:04:23', 0),
(131, 'Riley Bryant', 'riley.bryant@example.org', 'Do you offer cashbacks?', '2025-05-31 17:04:23', 0),
(132, 'Sebastian Hayes', 'seb.hayes@example.com', 'Amazing support!', '2025-05-31 17:04:23', 0),
(133, 'Emily Taylor', 'emily.taylor100@example.org', 'Need a callback for bulk order.', '2025-05-31 17:04:23', 0),
(134, 'William Harris', 'will.harris23@example.net', 'I forgot my password.', '2025-05-31 17:04:23', 0),
(135, 'Zoe Young', 'zoe.young19@example.com', 'When is the next offer?', '2025-05-31 17:04:23', 1),
(136, 'Mason Nelson', 'mason.nelson87@example.net', 'Looking for a special discount.', '2025-05-31 17:04:23', 1),
(137, 'Abigail Lee', 'abigail.lee@example.org', 'Just wanted to say thank you!', '2025-05-31 17:04:23', 1),
(138, 'demo', 'demo@gmail.com', 'demamooooo demammoooo', '2025-05-31 17:08:14', 1),
(140, '', '', '', '2025-07-18 09:03:20', 0),
(141, 'k', 'archana013@cloudthat.dev.com', 'auuuuuj', '2025-07-18 09:06:43', 1),
(142, 'kaushik kaushh', 'test1@gmail.com', 'hyyyyyyyyyyyyyyyy', '2025-09-21 10:20:08', 0),
(143, 'name', 'aaaaa@gmail.com', 'aaaaaaaaaaa', '2025-09-21 10:24:32', 0),
(144, 'root rooot', 'tv@gmail.com', 'mhee', '2025-09-21 10:25:21', 0),
(145, 'root rooot', 'tv@gmail.com', 'qwer', '2025-09-21 10:28:36', 0),
(146, 'sd', 'dreamcakes36@gmail.com', 'sdc', '2025-09-21 10:29:16', 0),
(147, 'Atta', 'aaa@gmail.com', 'asdf', '2025-09-21 10:33:32', 0),
(148, 'qqqq', 'qqq@gmail.com', 'qqq', '2025-09-21 10:33:51', 1),
(149, 'root rooot', '12kaush12@gmail.com', 'sdfg', '2025-09-21 10:34:14', 1),
(150, 'qqqq', 'kaushkaushik1@gmail.com', 'sdv', '2025-09-21 10:35:29', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `shop_owner_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `billing_name` varchar(255) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `billing_city` varchar(100) DEFAULT NULL,
  `billing_state` varchar(100) DEFAULT NULL,
  `billing_zip` varchar(20) DEFAULT NULL,
  `shipping_name` varchar(255) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `shipping_city` varchar(100) DEFAULT NULL,
  `shipping_state` varchar(100) DEFAULT NULL,
  `shipping_zip` varchar(20) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `shipping` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `paid_via` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `state` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `shop_owner_id`, `phone`, `address`, `city`, `pincode`, `billing_name`, `billing_address`, `billing_city`, `billing_state`, `billing_zip`, `shipping_name`, `shipping_address`, `shipping_city`, `shipping_state`, `shipping_zip`, `subtotal`, `tax`, `shipping`, `grand_total`, `payment_method`, `transaction_id`, `paid_via`, `status`, `created_at`, `state`, `district`) VALUES
(1, 13, '8150947767', 'mangalore', 'Mangalore', '575010', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 600.00, 30.00, 0.00, 630.00, 'cod', NULL, NULL, 'Delivered', '2025-05-09 17:16:17', '', ''),
(2, 13, '8150947767', 'mangalore', 'Mangalore', '575010', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1500.00, 75.00, 0.00, 1575.00, 'cod', NULL, NULL, 'Dispatched', '2025-05-09 18:57:32', '', ''),
(4, 13, '8150947767', 'mangalore', 'Udupi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3900.00, 195.00, 0.00, 4095.00, 'cod', NULL, NULL, 'Cancelled', '2025-05-09 20:19:51', '', ''),
(14, 18, '8150947767', 'mangalore', 'Mangalore', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 450.00, 22.50, 50.00, 522.50, 'pending', '', NULL, 'Delivered', '2025-05-16 09:46:47', '', ''),
(15, 18, '88888', 'manipal', 'Udupi', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4500.00, 225.00, 0.00, 4725.00, 'paid', '125656', NULL, 'Dispatched', '2025-05-16 09:50:36', '', ''),
(17, 13, '8150947767', 'uk', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1482.00, 74.10, 0.00, 1556.10, 'pending', '', NULL, 'Cancelled', '2025-05-17 18:27:01', 'Maharashtra', 'Latur'),
(18, 13, '1472583698', 'the main road of the west bengal the famuse city in the india around the world the nefjknf \r\nfbjhbv', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 450.00, 22.50, 50.00, 522.50, 'pending', '', NULL, 'Dispatched', '2025-05-17 18:35:25', 'Madhya Pradesh', 'Ashoknagar'),
(20, 13, '99999999999999999999', 'kutti kutti', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1200.00, 60.00, 0.00, 1260.00, 'pending', '', NULL, 'Delivered', '2025-05-17 20:40:37', 'Kerala', 'Thiruvananthapuram'),
(24, 13, '8150947767', 'Kunikera', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 600.00, 30.00, 0.00, 630.00, 'cod', '', NULL, 'Delivered', '2025-05-17 21:44:42', 'Karnataka', 'Koppal'),
(27, 13, '2222', 'wayanad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 450.00, 22.50, 50.00, 522.50, 'pending', '', NULL, 'Delivered', '2025-05-17 22:25:40', 'Kerala', 'Wayanad'),
(28, 19, '333333333333333', 'tumakur karnataka ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 15.00, 50.00, 365.00, 'paid', '11111111111', NULL, 'Delivered', '2025-05-18 10:57:03', 'Karnataka', 'Tumakuru'),
(34, 19, '1472583698', 'mangalore', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 150.00, 7.50, 50.00, 207.50, 'paid', '11111111111', NULL, 'Cancelled', '2025-05-18 11:26:35', 'Odisha', 'Angul'),
(35, 19, '8150947767', 'a', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 150.00, 7.50, 50.00, 207.50, 'paid', '1111111111111', NULL, 'Cancelled', '2025-05-18 11:34:03', 'Andhra Pradesh', 'Anantapur'),
(36, 19, '8150947767', 'uk', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 150.00, 7.50, 50.00, 207.50, 'paid', '11111111111', NULL, 'Cancelled', '2025-05-18 17:34:56', 'Manipur', 'Ukhrul'),
(48, 19, '8150947767', 'n', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 15.00, 50.00, 365.00, 'pending', '', NULL, 'Delivered', '2025-05-18 19:31:55', 'Andhra Pradesh', 'East Godavari'),
(58, 19, '8150947767', 'online', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 15.00, 50.00, 365.00, 'paid', '123@kaushik', NULL, 'Delivered', '2025-05-18 20:37:11', 'Andhra Pradesh', 'Chittoor'),
(59, 19, '8150947767', 'offline', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 15.00, 50.00, 365.00, 'cod', '', NULL, 'Delivered', '2025-05-18 20:37:50', 'Chhattisgarh', 'Kabirdham'),
(60, 19, '8150947767', 'offline metho checking peeninding and cod', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 15.00, 50.00, 365.00, 'cod', '', NULL, 'Delivered', '2025-05-18 20:49:56', 'Jharkhand', 'Lohardaga'),
(61, 19, '630', 'online paid msg', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 600.00, 30.00, 0.00, 630.00, 'cod', '123@kaushik', NULL, 'Delivered', '2025-05-18 20:51:26', 'Nagaland', 'Wokha'),
(62, 19, '8150947767', 'online method', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 15.00, 50.00, 365.00, 'paid', '123@kaushik', NULL, 'Delivered', '2025-05-18 20:59:47', 'Meghalaya', 'West Khasi Hills'),
(63, 19, '8150947767', 'offline checking pending ,paid', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 98.00, 4.90, 50.00, 152.90, 'cod', '', NULL, 'Delivered', '2025-05-18 21:01:05', 'Madhya Pradesh', 'Dindori'),
(64, 19, '1472583698', 'naga', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2498.00, 124.90, 0.00, 2622.90, 'cod', '', NULL, 'Delivered', '2025-05-19 22:07:42', 'Nagaland', 'Shamator'),
(65, 19, '8150947767', 'odisa', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 565.00, 28.25, 0.00, 593.25, 'paid', '85201478', NULL, 'Delivered', '2025-05-22 18:45:34', 'Odisha', 'Cuttack'),
(66, 19, '100', 'br most selling product', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20000.00, 1000.00, 0.00, 21000.00, 'cod', '', NULL, 'Delivered', '2025-05-22 18:59:08', 'Bihar', 'Katihar'),
(67, 19, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 120.00, 6.00, 50.00, 176.00, 'cod', '', NULL, 'Delivered', '2025-05-22 20:20:08', 'Mizoram', 'Kolasib'),
(68, 20, '8150947767', 'hills', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10675.00, 533.75, 0.00, 11208.75, 'paid', '2222222222', NULL, 'Delivered', '2025-05-26 21:54:07', 'Meghalaya', 'West Jaintia Hills'),
(69, 13, '9986170019', 'kasaragob', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3108.00, 155.40, 0.00, 3263.40, 'cod', '', NULL, 'Delivered', '2025-05-26 22:08:57', 'Kerala', 'Kasaragod'),
(70, 13, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 270.00, 13.50, 50.00, 333.50, 'pending', '', NULL, 'Delivered', '2025-05-26 22:25:43', 'Nagaland', 'Phek'),
(72, 13, '1472583698', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 25.00, 1.25, 50.00, 76.25, 'cod', '', NULL, 'Delivered', '2025-05-26 22:34:28', 'Odisha', 'Cuttack'),
(73, 20, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2925.00, 146.25, 0.00, 3071.25, 'paid', '123@kaushik', NULL, 'Delivered', '2025-06-29 20:14:32', 'Odisha', 'Deogarh'),
(74, 21, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 900.00, 45.00, 0.00, 945.00, 'paid', '123@kaushik', NULL, 'Cancelled', '2025-06-29 22:06:01', 'Odisha', 'Balasore'),
(75, 21, '8150947767', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 900.00, 45.00, 0.00, 945.00, 'cod', '', NULL, 'Delivered', '2025-06-29 22:36:47', 'Meghalaya', 'East Khasi Hills'),
(76, 20, '789456123', 'edc', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 200.00, 10.00, 50.00, 260.00, 'paid', '', NULL, 'Cancelled', '2025-07-18 15:04:57', 'Andhra Pradesh', 'Anantapur'),
(77, 20, '852410', 'plk,mplkm', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10.00, 0.50, 50.00, 60.50, 'cod', '', NULL, 'Delivered', '2025-07-18 15:13:28', 'Maharashtra', 'Latur'),
(78, 20, '85209637', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 400.00, 20.00, 50.00, 470.00, 'paid', '', NULL, 'Delivered', '2025-08-14 14:25:46', 'Karnataka', 'Kalaburagi'),
(81, 20, '5555555555', 'aaa', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 199.00, 9.95, 50.00, 258.95, 'paid', '', NULL, 'Cancelled', '2025-08-15 23:31:49', 'Andhra Pradesh', 'Anantapur'),
(82, 20, '5555555555', 'kkk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 199.00, 9.95, 50.00, 258.95, 'pending', '', NULL, 'Delivered', '2025-08-15 23:45:50', 'Arunachal Pradesh', 'Kamle'),
(83, 20, '1591591599', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 200.00, 10.00, 50.00, 260.00, 'pending', '', NULL, 'Delivered', '2025-08-16 18:03:07', 'Karnataka', 'Koppal'),
(84, 20, '8150947767', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 398.00, 19.90, 50.00, 467.90, 'paid', '', NULL, 'Delivered', '2025-08-16 18:07:39', 'Odisha', 'Cuttack'),
(85, 20, '383838383838', 'goooooaa', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 36920.00, 1846.00, 0.00, 38766.00, 'paid', '', NULL, 'Delivered', '2025-08-16 22:05:19', 'Goa', 'North Goa'),
(86, 20, '3333333333', 'mmm', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 270.00, 13.50, 50.00, 333.50, 'pending', '', NULL, 'Cancelled', '2025-08-17 17:53:10', 'Kerala', 'Ernakulam'),
(87, 20, '99', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 199.00, 9.95, 50.00, 258.95, 'pending', '', NULL, 'Cancelled', '2025-08-17 17:57:28', 'Odisha', 'Cuttack'),
(88, 20, '8150947767', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 250.00, 12.50, 50.00, 312.50, 'paid', '', NULL, 'Cancelled', '2025-08-17 18:00:24', 'Madhya Pradesh', 'Datia'),
(89, 20, '8150947767', 'ko', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 199.00, 9.95, 50.00, 258.95, 'paid', '', NULL, 'Delivered', '2025-08-17 18:04:07', 'Kerala', 'Thiruvananthapuram'),
(90, 20, '7415826931', 'asdghhh', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 150.00, 7.50, 50.00, 207.50, 'cod', '', NULL, 'Delivered', '2025-08-26 12:00:42', 'Kerala', 'Thrissur'),
(91, 20, '8150947767', 'nanthor', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 100.00, 5.00, 50.00, 155.00, 'paid', '', NULL, 'Dispatched', '2025-08-27 19:22:21', 'Karnataka', 'Belagavi'),
(92, 20, '9999999999999', 'cash on delivery', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 210.00, 10.50, 50.00, 270.50, 'pending', '', NULL, 'Cancelled', '2025-08-27 19:29:19', 'Manipur', 'Chandel'),
(93, 20, '969696969696', 'some', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 100.00, 5.00, 50.00, 155.00, 'paid', '', NULL, 'Dispatched', '2025-08-27 20:38:58', 'Odisha', 'Boudh'),
(94, 20, '2222', 'zoooom', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1200.00, 60.00, 0.00, 1260.00, 'paid', '12345 testing 123', NULL, 'Dispatched', '2025-08-27 20:58:57', 'Nagaland', 'Zünheboto'),
(95, 20, '3333333333333', 'house number 33', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 75.00, 3.75, 50.00, 128.75, 'paid', NULL, NULL, 'Cancelled', '2025-08-27 21:04:12', 'Arunachal Pradesh', 'Changlang'),
(97, 20, '77777777', '777777', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 99.00, 4.95, 50.00, 153.95, 'paid', '77777', NULL, 'Delivered', '2025-08-27 21:28:28', 'Odisha', 'Angul'),
(98, 20, '88888', 'dh', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15.00, 0.75, 50.00, 65.75, 'paid', 'Card: 852741963741 | Exp: 12/85 | CVV: 123', NULL, 'Dispatched', '2025-08-27 21:44:13', 'Odisha', 'Angul'),
(99, 20, '8150948888', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 600.00, 30.00, 0.00, 630.00, 'paid', '74108520963', NULL, 'Delivered', '2025-09-07 12:08:25', 'Mizoram', 'Saitual'),
(100, 20, '8150948888', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 120.00, 6.00, 50.00, 176.00, 'pending', NULL, NULL, 'Delivered', '2025-09-07 12:11:36', 'Mizoram', 'Mamit'),
(101, 20, '1472583698', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 200.00, 10.00, 50.00, 260.00, 'paid', '5555555555', NULL, 'Delivered', '2025-09-07 12:52:15', 'Andhra Pradesh', 'Anantapur'),
(102, 20, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 59.00, 2.95, 50.00, 111.95, 'pending', NULL, NULL, 'Delivered', '2025-09-07 12:53:01', 'Odisha', 'Balangir'),
(103, 20, '8888855555', 'lk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 149.00, 7.45, 50.00, 206.45, 'paid', 'Card: 7410852963 | Exp: 12/12 | CVV: 333', NULL, 'Delivered', '2025-09-07 12:54:29', 'Meghalaya', 'West Khasi Hills'),
(104, 20, '9999999999999', 'lk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 50.00, 2.50, 50.00, 102.50, 'paid', 'Card: ddcd | Exp: 33/12 | CVV: 4444', NULL, 'Pending', '2025-09-07 13:12:38', 'Maharashtra', 'Mumbai Suburban'),
(105, 20, '8150947767', '852', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 120.00, 6.00, 50.00, 176.00, 'paid', 'Card: 7410 | Exp: 12/12 | CVV: 123', NULL, 'Pending', '2025-09-07 13:24:33', 'Maharashtra', 'Ahmednagar'),
(106, 20, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 30.00, 1.50, 50.00, 81.50, 'paid', 'Card: 1425 2556 4546 5565 | Exp: 11/11 | CVV: 111', NULL, 'Pending', '2025-09-07 13:47:38', 'Mizoram', 'Aizawl'),
(107, 20, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90.00, 4.50, 50.00, 144.50, 'paid', 'Card: 1234 5678 9635 | Exp: 99/99 | CVV: 000', NULL, 'Pending', '2025-09-07 13:54:45', 'Nagaland', 'Zünheboto'),
(108, 20, '8150947767', 'jkhjk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 80.00, 4.00, 50.00, 134.00, 'paid', 'Card: 1235 6478 9655 5555 | Exp: 99/99 | CVV: 123', NULL, 'Pending', '2025-09-07 14:03:23', 'Nagaland', 'Wokha'),
(109, 20, '78888852', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 149.00, 7.45, 50.00, 206.45, 'paid', 'Card: 7485965654789555 | Exp: 12/41 | CVV: 123', NULL, 'Delivered', '2025-09-07 14:28:36', 'Kerala', 'Thiruvananthapuram'),
(110, 20, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 200.00, 10.00, 50.00, 260.00, 'pending', NULL, NULL, 'Pending', '2025-09-21 16:31:41', 'Nagaland', 'Zünheboto'),
(111, 20, '11111111', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20.00, 1.00, 50.00, 71.00, 'paid', NULL, NULL, 'Pending', '2025-09-21 16:32:32', 'Mizoram', 'Aizawl'),
(112, 20, '8150947767', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 100.00, 5.00, 50.00, 155.00, 'paid', NULL, NULL, 'Pending', '2025-09-21 16:33:37', 'Mizoram', 'Serchhip'),
(113, 20, '1472583698', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 149.00, 7.45, 50.00, 206.45, 'paid', 'Card: 7418529636985647 | Exp: 12/25 | CVV: 333', NULL, 'Pending', '2025-09-21 16:36:59', 'Manipur', 'Ukhrul'),
(114, 20, '8150947767', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20.00, 1.00, 50.00, 71.00, 'paid', 'Card: 7410852096385206 | Exp: 12/25 | CVV: 111', NULL, 'Pending', '2025-09-21 16:46:03', 'Nagaland', 'Zünheboto'),
(115, 20, '8150947767', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 90.00, 4.50, 50.00, 144.50, 'pending', NULL, NULL, 'Pending', '2025-09-21 17:01:26', 'Goa', 'North Goa'),
(116, 20, '2222', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 59.00, 2.95, 50.00, 111.95, 'paid', 'Card: 1234567890234567', NULL, 'Pending', '2025-09-21 17:02:57', 'Maharashtra', 'Mumbai City'),
(117, 20, '9999999999999', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 240.00, 12.00, 50.00, 302.00, 'paid', 'check123', NULL, 'Pending', '2025-09-21 17:04:52', 'Goa', 'North Goa'),
(118, 20, '815094776', 'mangalore', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1385.00, 69.25, 0.00, 1454.25, 'pending', NULL, NULL, 'Pending', '2025-09-21 19:59:10', 'Maharashtra', 'Jalgaon'),
(119, 20, '1234567890', 'uk', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 120.00, 6.00, 50.00, 176.00, 'paid', '5555555555', NULL, 'Pending', '2025-09-21 20:07:27', 'Maharashtra', 'Latur');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `gross_profit` decimal(10,2) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `selling_price`, `cost_price`, `subtotal`, `gross_profit`, `product_image`) VALUES
(1, 13, 26, 'Fortune Chakki', 11, 98.00, 100.00, 1078.00, -22.00, NULL),
(2, 14, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 3, 150.00, 200.00, 450.00, -150.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(3, 15, 27, 'India Gate', 15, 300.00, 300.00, 4500.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(4, 16, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(5, 17, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 4, 150.00, 200.00, 600.00, -200.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(6, 17, 26, 'Fortune Chakki', 9, 98.00, 100.00, 882.00, -18.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(7, 18, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(8, 18, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(9, 19, 27, 'India Gate', 4, 300.00, 300.00, 1200.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(10, 20, 27, 'India Gate', 4, 300.00, 300.00, 1200.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(11, 21, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(12, 22, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(13, 23, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(14, 24, 27, 'India Gate', 2, 300.00, 300.00, 600.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(15, 25, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 2, 150.00, 200.00, 300.00, -100.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(16, 26, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(17, 27, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 3, 150.00, 200.00, 450.00, -150.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(18, 28, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 2, 150.00, 200.00, 300.00, -100.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(19, 29, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(20, 30, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 2, 150.00, 200.00, 300.00, -100.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(21, 31, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(22, 32, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(23, 33, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(24, 34, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(25, 35, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(26, 36, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(27, 37, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 200.00, 150.00, -50.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(28, 38, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(29, 39, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(30, 40, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(31, 41, 26, 'Fortune Chakki', 1, 98.00, 100.00, 98.00, -2.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(32, 42, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(33, 43, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(35, 45, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(37, 47, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(38, 48, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(39, 49, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(40, 50, 27, 'India Gate', 6, 300.00, 300.00, 1800.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(41, 50, 26, 'Fortune Chakki', 4, 98.00, 100.00, 392.00, -8.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(42, 50, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 6, 150.00, 200.00, 900.00, -300.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(43, 51, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(44, 52, 26, 'Fortune Chakki', 1, 98.00, 100.00, 98.00, -2.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(45, 53, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 2, 150.00, 200.00, 300.00, -100.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(46, 54, 25, 'Aashirvaad Superior MP Whole Wheat Atta', 3, 150.00, 200.00, 450.00, -150.00, '1746790888_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(47, 55, 26, 'Fortune Chakki', 1, 98.00, 100.00, 98.00, -2.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(48, 56, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(49, 57, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(50, 58, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(51, 59, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(52, 60, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(53, 61, 27, 'India Gate', 2, 300.00, 300.00, 600.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(54, 62, 27, 'India Gate', 1, 300.00, 300.00, 300.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(55, 63, 26, 'Fortune Chakki', 1, 98.00, 100.00, 98.00, -2.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(56, 64, 26, 'Fortune Chakki', 1, 98.00, 100.00, 98.00, -2.00, '1746791027_96024aee-b3dc-429f-929a-c5e0665c8594.jpg'),
(57, 64, 27, 'India Gate', 8, 300.00, 300.00, 2400.00, 0.00, '1746791104_India Gate Kolam Rice.jpg'),
(58, 65, 28, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 170.00, 150.00, -20.00, '1747908330_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(59, 65, 42, 'LuvLap 3 in 1 Baby Bed, Sleeping Bag & Carry Nest (Blue, New Born)', 3, 45.00, 50.00, 135.00, -15.00, '1747910875_LuvLap 3 in 1 Baby Bed, Sleeping Bag & Carry Nest (Blue, New Born).jpg'),
(60, 65, 33, 'K-Pra Thalipeeth Bhajani Flour Mix', 1, 30.00, 30.00, 30.00, 0.00, '1747909835_K-Pra Thalipeeth Bhajani Flour Mix.jpg'),
(61, 65, 39, 'India Gate Kolam Rice', 1, 250.00, 200.00, 250.00, 50.00, '1747910655_India Gate Kolam Rice.jpg'),
(62, 66, 40, 'Daawat Rozana Super Basmati Rice', 100, 200.00, 200.00, 20000.00, 0.00, '1747910710_Daawat Rozana Super Basmati Rice.jpg'),
(63, 67, 33, 'K-Pra Thalipeeth Bhajani Flour Mix', 4, 30.00, 30.00, 120.00, 0.00, '1747909835_K-Pra Thalipeeth Bhajani Flour Mix.jpg'),
(65, 68, 35, 'True Elements Super Grains Oat Flour', 1, 200.00, 250.00, 200.00, -50.00, '1747909955_True Elements Super Grains Oat Flour.jpg'),
(66, 68, 36, 'Basic Moong Dal (Dhuli)', 1, 25.00, 50.00, 25.00, -25.00, '1747910129_Basic Moong Dal (Dhuli).jpg'),
(68, 69, 41, 'Daawat Pulav Basmati Rice (Slender Grains)', 1, 270.00, 270.00, 270.00, 0.00, '1747910765_Daawat Pulav Basmati Rice (Slender Grains).jpg'),
(69, 69, 40, 'Daawat Rozana Super Basmati Rice', 1, 200.00, 200.00, 200.00, 0.00, '1747910710_Daawat Rozana Super Basmati Rice.jpg'),
(70, 69, 36, 'Basic Moong Dal (Dhuli)', 1, 25.00, 50.00, 25.00, -25.00, '1747910129_Basic Moong Dal (Dhuli).jpg'),
(71, 69, 39, 'India Gate Kolam Rice', 1, 250.00, 200.00, 250.00, 50.00, '1747910655_India Gate Kolam Rice.jpg'),
(72, 69, 38, 'Tata Sampann Unpolished Yellow Moong Dal (Dhuli) Split', 1, 30.00, 55.00, 30.00, -25.00, '1747919126_Tata Sampann Unpolished Kali Urad (Sabut).jpg'),
(73, 69, 37, 'Tata Sampann Unpolished Green Moong Dal', 1, 25.00, 75.00, 25.00, -50.00, '1747910237_Tata Sampann Unpolished Green Moong (Sabut) Whole Dal.jpg'),
(74, 69, 34, 'Rajdhani Chana Sattu', 2, 70.00, 75.00, 140.00, -10.00, '1747909897_Rajdhani Chana Sattu.jpg'),
(75, 69, 35, 'True Elements Super Grains Oat Flour', 2, 200.00, 250.00, 400.00, -100.00, '1747909955_True Elements Super Grains Oat Flour.jpg'),
(76, 69, 32, 'Samrat MP Rava', 2, 49.00, 50.00, 98.00, -2.00, '1747909703_Samrat MP Sooji Rava.jpg'),
(77, 69, 29, 'Fortune Chakki Fresh (100% Atta, 0% Maida) Atta', 1, 205.00, 305.00, 205.00, -100.00, '1747909389_380156c.jpg'),
(78, 69, 30, 'Pro Nature Whole Wheat Organic Atta', 1, 250.00, 250.00, 250.00, 0.00, '1747910044_Pro Nature Whole Wheat Organic Atta.jpg'),
(79, 69, 31, 'Rajdhani Besan', 1, 70.00, 80.00, 70.00, -10.00, '1747909617_Rajdhani Besan (1 kg).jpg'),
(80, 69, 28, 'Aashirvaad Superior MP Whole Wheat Atta', 1, 150.00, 170.00, 150.00, -20.00, '1747908330_Aashirvaad Superior MP Whole Wheat Atta.jpg'),
(81, 69, 42, 'LuvLap 3 in 1 Baby Bed, Sleeping Bag & Carry Nest (Blue, New Born)', 1, 45.00, 50.00, 45.00, -5.00, '1747910875_LuvLap 3 in 1 Baby Bed, Sleeping Bag & Carry Nest (Blue, New Born).jpg'),
(82, 70, 41, 'Daawat Pulav Basmati Rice (Slender Grains)', 1, 270.00, 270.00, 270.00, 0.00, '1747910765_Daawat Pulav Basmati Rice (Slender Grains).jpg'),
(83, 71, 39, 'India Gate Kolam Rice', 1, 250.00, 200.00, 250.00, 50.00, '1747910655_India Gate Kolam Rice.jpg'),
(84, 72, 36, 'Basic Moong Dal (Dhuli)', 1, 25.00, 50.00, 25.00, -25.00, '1747910129_Basic Moong Dal (Dhuli).jpg'),
(87, 74, 44, 'Maate Baby Travel Bag (Brown)', 1, 900.00, 1499.00, 900.00, -599.00, '1747919329_Maate Baby Travel Bag (Brown).jpg'),
(88, 75, 44, 'Maate Baby Travel Bag (Brown)', 1, 900.00, 1499.00, 900.00, -599.00, '1747919329_Maate Baby Travel Bag (Brown).jpg'),
(89, 76, 40, 'Daawat Rozana Super Basmati Rice', 1, 200.00, 200.00, 200.00, 0.00, '1747910710_Daawat Rozana Super Basmati Rice.jpg'),
(90, 77, 48, 'ML', 1, 10.00, 50.00, 10.00, -40.00, '1751728293_27691.jpg'),
(91, 78, 45, 'Test Unsold Product', 2, 200.00, 100.00, 400.00, 200.00, 'test.jpg'),
(92, 79, 47, 'Demo Product', 1, 10.00, 100.00, 10.00, -90.00, 'demo.jpg'),
(94, 81, 49, 'no', 1, 199.00, 200.00, 199.00, -1.00, '1755267528_27691.jpg'),
(95, 82, 49, 'no', 1, 199.00, 200.00, 199.00, -1.00, '1755267528_27691.jpg'),
(96, 83, 50, 'abc', 1, 200.00, 500.00, 200.00, -300.00, '1755347531_qunty.jpg'),
(97, 84, 49, 'no', 2, 199.00, 200.00, 398.00, -2.00, '1755267528_27691.jpg'),
(98, 85, 35, 'True Elements Super Grains Oat Flour', 37, 200.00, 250.00, 7400.00, -1850.00, '1747909955_True Elements Super Grains Oat Flour.jpg'),
(99, 85, 29, 'Fortune Chakki Fresh (100% Atta, 0% Maida) Atta', 144, 205.00, 305.00, 29520.00, -14400.00, '1747909389_380156c.jpg'),
(100, 86, 41, 'Daawat Pulav Basmati Rice (Slender Grains)', 1, 270.00, 270.00, 270.00, 0.00, '1747910765_Daawat Pulav Basmati Rice (Slender Grains).jpg'),
(101, 87, 49, 'no', 1, 199.00, 200.00, 199.00, -1.00, '1755267528_27691.jpg'),
(102, 88, 39, 'India Gate Kolam Rice', 1, 250.00, 200.00, 250.00, 50.00, '1747910655_India Gate Kolam Rice.jpg'),
(103, 89, 49, 'no', 1, 199.00, 200.00, 199.00, -1.00, '1755267528_27691.jpg'),
(104, 90, 54, 'Organic Tattva Organic Urad Dal (Dhuli)', 1, 150.00, 120.00, 150.00, 30.00, '1756189629_Organic Tattva Organic Urad Dal (Dhuli).jpg'),
(105, 91, 127, 'RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2', 1, 100.00, 120.00, 100.00, -20.00, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2.jpg'),
(106, 92, 74, 'Slurrp Farm Banana Chocochip Pancake Mix', 1, 210.00, 180.00, 210.00, 30.00, '1756195853_Slurrp Farm Banana Chocochip Pancake Mix.jpg'),
(107, 93, 112, 'MOM - Meal Of The Moment Ghee Rava Upma With Bhujia', 1, 100.00, 120.00, 100.00, -20.00, '1756200578_MOM - Meal Of The Moment Ghee Rava Upma With Bhujia.jpg'),
(108, 94, 104, 'Jacob\'s Creek Unvined Shiraz Non-Alcoholic Wine', 1, 1200.00, 1500.00, 1200.00, -300.00, '1756198854_Jacob\'s Creek Unvined Shiraz Non-Alcoholic Wine.jpg'),
(109, 95, 95, 'Raw Pressery Coconut Water - Pack of 6', 1, 75.00, 50.00, 75.00, 25.00, '1756197718_Raw Pressery Coconut Water - Pack of 6.jpg'),
(110, 96, 77, 'Nongshim Kimchi Ramyun Noodle Soup', 1, 180.00, 90.00, 180.00, 90.00, '1756196547_Nongshim Kimchi Ramyun Noodle Soup.jpg'),
(111, 97, 113, 'Amul Lite Milk Fat Spread', 1, 99.00, 100.00, 99.00, -1.00, '1756200648_Amul Lite Milk Fat Spread.jpg'),
(112, 98, 72, 'Britannia Little Hearts Classic Biscuit', 1, 15.00, 15.00, 15.00, 0.00, '1756195641_Britannia Little Hearts Classic Biscuit.jpg'),
(113, 99, 127, 'RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2', 6, 100.00, 120.00, 600.00, -120.00, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2.jpg'),
(114, 100, 123, 'Licious Brown Eggs', 1, 100.00, 110.00, 100.00, -10.00, '1756201582_Licious Brown Eggs.jpg'),
(115, 100, 126, 'Amul Kool Rose Flavoured Milk', 1, 20.00, 25.00, 20.00, -5.00, '1756202148_Amul Kool Rose Flavoured Milk.jpg'),
(116, 101, 116, 'Amulya Dairy Whitener', 1, 200.00, 250.00, 200.00, -50.00, '1756200939_Amulya Dairy Whitener.jpg'),
(117, 102, 121, 'Delfrez Nutri White Eggs', 1, 59.00, 60.00, 59.00, -1.00, '1756201447_Delfrez Nutri White Eggs.jpg'),
(118, 103, 125, 'Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3', 1, 149.00, 150.00, 149.00, -1.00, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3.jpg'),
(119, 104, 110, 'iD Idli & Dosa Batter -', 1, 50.00, 90.00, 50.00, -40.00, '1756200419_iD Idli & Dosa Batter - 500 g.jpg'),
(120, 105, 105, 'Patanjali Amla Herbal Juice', 1, 120.00, 220.00, 120.00, -100.00, '1756198975_Patanjali Amla Herbal Juice.jpg'),
(121, 106, 109, 'Sting Energy Drink', 1, 30.00, 35.00, 30.00, -5.00, '1756200304_Sting Energy Drink (250 ml).jpg'),
(122, 107, 98, 'Slice Mango Drink', 1, 90.00, 95.00, 90.00, -5.00, '1756198194_Slice Mango Drink (1.75 l).jpg'),
(123, 108, 99, 'Raw Pressery Alphonso Mango Drink', 1, 80.00, 90.00, 80.00, -10.00, '1756198318_Raw Pressery Alphonso Mango Drink - Pack of 6.jpg'),
(124, 109, 125, 'Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3', 1, 149.00, 150.00, 149.00, -1.00, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3.jpg'),
(125, 110, 127, 'RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2', 2, 100.00, 120.00, 200.00, -40.00, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2.jpg'),
(126, 111, 126, 'Amul Kool Rose Flavoured Milk', 1, 20.00, 25.00, 20.00, -5.00, '1756202148_Amul Kool Rose Flavoured Milk.jpg'),
(127, 112, 127, 'RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2', 1, 100.00, 120.00, 100.00, -20.00, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2.jpg'),
(128, 113, 125, 'Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3', 1, 149.00, 150.00, 149.00, -1.00, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3.jpg'),
(129, 114, 126, 'Amul Kool Rose Flavoured Milk', 1, 20.00, 25.00, 20.00, -5.00, '1756202148_Amul Kool Rose Flavoured Milk.jpg'),
(130, 115, 124, 'UPF Healthy Brown Eggs', 1, 90.00, 95.00, 90.00, -5.00, '1756201967_UPF Healthy Brown Eggs.jpg'),
(131, 116, 121, 'Delfrez Nutri White Eggs', 1, 59.00, 60.00, 59.00, -1.00, '1756201447_Delfrez Nutri White Eggs.jpg'),
(132, 117, 117, 'Mother Dairy - Dairy Whitener', 1, 240.00, 250.00, 240.00, -10.00, '1756201098_Mother Dairy - Dairy Whitener.jpg'),
(133, 118, 107, 'Evocus Black Alkaline Water', 1, 65.00, 70.00, 65.00, -5.00, '1756200109_Evocus Black Alkaline Water.jpg'),
(134, 118, 105, 'Patanjali Amla Herbal Juice', 1, 120.00, 220.00, 120.00, -100.00, '1756198975_Patanjali Amla Herbal Juice.jpg'),
(135, 118, 104, 'Jacob\'s Creek Unvined Shiraz Non-Alcoholic Wine', 1, 1200.00, 1500.00, 1200.00, -300.00, '1756198854_Jacob\'s Creek Unvined Shiraz Non-Alcoholic Wine.jpg'),
(136, 119, 85, 'Gala Broom and Jhadu', 1, 120.00, 120.00, 120.00, 0.00, '1756196884_Gala Broom and Jhadu (Plastic Sticks).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `package_size` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cp_per_unit` decimal(10,2) DEFAULT NULL,
  `sp_per_unit` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_offer_product` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `package_size`, `description`, `cp_per_unit`, `sp_per_unit`, `stock`, `image`, `created_at`, `price`, `is_offer_product`) VALUES
(28, 34, 'Aashirvaad Superior MP Whole Wheat Atta', '5kg', 'Made from the finest quality MP wheat, Aashirvaad Superior Atta ensures soft and fluffy rotis every time. It is processed with the latest technology to retain natural nutrients and fiber.', 170.00, 150.00, 98, '1747908330_Aashirvaad Superior MP Whole Wheat Atta.jpg', '2025-05-22 10:05:30', 0.00, 0),
(29, 34, 'Fortune Chakki Fresh (100% Atta, 0% Maida) Atta', '5kg', 'Fortune Chakki Fresh Atta is made from 100% whole wheat and contains 0% maida, ensuring wholesome nutrition and soft, fluffy rotis. Stone-ground for authentic taste and texture.', 305.00, 205.00, 1, '1747909389_380156c.jpg', '2025-05-22 10:23:09', 0.00, 0),
(30, 34, 'Pro Nature Whole Wheat Organic Atta', '7kg', 'Pro Nature Organic Whole Wheat Atta is made from 100% certified organic wheat, grown without synthetic pesticides or fertilizers. It offers a rich taste, high fiber content, and better nutrition for a healthy lifestyle.', 250.00, 250.00, 69, '1747910044_Pro Nature Whole Wheat Organic Atta.jpg', '2025-05-22 10:25:23', 0.00, 0),
(31, 34, 'Rajdhani Besan', '1 kg', 'Rajdhani Besan is made from 100% pure chana dal, finely ground to deliver a smooth texture and rich taste. Ideal for preparing a variety of snacks and traditional Indian dishes like pakoras, dhokla, and chilla.', 80.00, 70.00, 49, '1747909617_Rajdhani Besan (1 kg).jpg', '2025-05-22 10:26:57', 0.00, 0),
(32, 34, 'Samrat MP Rava', 'Samrat MP Rava is made from premium quality MP whe', '1 kg', 50.00, 49.00, 53, '1747909703_Samrat MP Sooji Rava.jpg', '2025-05-22 10:28:23', 0.00, 0),
(33, 34, 'K-Pra Thalipeeth Bhajani Flour Mix', '500g', 'K-Pra Thalipeeth Bhajani is a traditional Maharashtrian multigrain flour mix used to prepare delicious and nutritious Thalipeeth. Made from a blend of roasted grains, pulses, and spices, it offers authentic taste and wholesome goodness.', 30.00, 30.00, 29, '1747909835_K-Pra Thalipeeth Bhajani Flour Mix.jpg', '2025-05-22 10:30:35', 0.00, 0),
(34, 34, 'Rajdhani Chana Sattu', '1kg', 'Rajdhani Chana Sattu is made from roasted Bengal gram, finely ground to provide a nutritious, high-protein flour. Ideal for preparing refreshing drinks, porridges, and traditional recipes packed with energy and flavor.', 75.00, 70.00, 18, '1747909897_Rajdhani Chana Sattu.jpg', '2025-05-22 10:31:37', 0.00, 0),
(35, 34, 'True Elements Super Grains Oat Flour', '500g', 'True Elements Oat Flour is made from 100% whole grain oats, finely milled to retain maximum nutrition. It’s gluten-free, rich in fiber, and perfect for healthy baking and cooking.', 250.00, 200.00, 2, '1747909955_True Elements Super Grains Oat Flour.jpg', '2025-05-22 10:32:35', 0.00, 0),
(36, 34, 'Basic Moong Dal (Dhuli)', '500g', 'Basic Moong Dal (Dhuli) unpacked', 50.00, 25.00, 46, '1747910129_Basic Moong Dal (Dhuli).jpg', '2025-05-22 10:35:29', 0.00, 0),
(37, 34, 'Tata Sampann Unpolished Green Moong Dal', '11kg', 'Tata Sampann Unpolished Green Moong Dal is whole, natural, and unpolished, retaining all the nutrients and fiber. Ideal for healthy cooking, it offers a fresh taste and excellent texture for dals and sprouts.', 75.00, 25.00, 67, '1747910237_Tata Sampann Unpolished Green Moong (Sabut) Whole Dal.jpg', '2025-05-22 10:36:55', 0.00, 0),
(38, 34, 'Tata Sampann Unpolished Yellow Moong Dal (Dhuli) Split', '2KG', 'Tata Sampann Yellow Moong Dal (Dhuli) is unpolished and naturally split, retaining its rich nutrients and flavor. Ideal for making dals, soups, and other healthy dishes with a smooth texture.', 55.00, 30.00, 64, '1747919126_Tata Sampann Unpolished Kali Urad (Sabut).jpg', '2025-05-22 10:39:49', 0.00, 0),
(39, 34, 'India Gate Kolam Rice', '5kg', 'India Gate Kolam Rice is a premium variety known for its excellent aroma, fine grains, and delicious taste. Perfect for daily meals and special dishes', 200.00, 250.00, 246, '1747910655_India Gate Kolam Rice.jpg', '2025-05-22 10:44:15', 0.00, 0),
(40, 34, 'Daawat Rozana Super Basmati Rice', '5kg', 'Daawat Rozana Super Basmati Rice offers long grains with a fragrant aroma, ideal for everyday cooking with a rich taste.', 200.00, 200.00, 98, '1747910710_Daawat Rozana Super Basmati Rice.jpg', '2025-05-22 10:45:10', 0.00, 0),
(41, 34, 'Daawat Pulav Basmati Rice (Slender Grains)', '5kg', 'Premium slender grain basmati rice, perfect for flavorful pulav and biryani dishes with a delicate aroma and fluffy texture.', 270.00, 270.00, 52, '1747910765_Daawat Pulav Basmati Rice (Slender Grains).jpg', '2025-05-22 10:46:05', 0.00, 0),
(45, 34, 'Test Unsold Product', '1kg', 'This is a test product.', 100.00, 200.00, 48, 'test.jpg', '2025-06-29 14:40:44', 0.00, 1),
(50, 34, 'abc', '5', 'abccdd', 500.00, 200.00, 29, '1755347531_qunty.jpg', '2025-08-16 12:32:11', 0.00, 0),
(54, 34, 'Organic Tattva Organic Urad Dal (Dhuli)', '1 kg', 'Organic Urad Dal Dhuli (split and dehusked black gram) is sourced from certified organic farms. It is rich in protein, iron, and dietary fiber, making it ideal for a healthy and balanced diet. Commonly used in Indian cuisine for dishes like dals, soups, and savory batters (e.g., dosa, idli).', 120.00, 150.00, 74, '1756189629_Organic Tattva Organic Urad Dal (Dhuli).jpg', '2025-08-26 06:27:09', 149.00, 1),
(55, 34, 'Millets & More Cheese Millet Bhel', '200 g', 'A crunchy and tasty snack made from nutritious millets mixed with cheese flavor. It’s a healthy alternative to traditional bhel, rich in fiber and gluten-free, perfect for guilt-free snacking.', 50.00, 50.00, 33, '1756190040_Millets & More Cheese Millet Bhel.jpg', '2025-08-26 06:34:00', 0.00, 0),
(56, 61, 'LuvLap 3 in 1 Baby Bed, Sleeping Bag & Carry Nest (Blue, New Born)', '1', 'This versatile 3-in-1 baby essential combines a cozy baby bed, a warm sleeping bag, and a portable carry nest, designed especially for newborns. The soft, breathable fabric ensures comfort and safety, while the compact and lightweight design makes it perfect for travel and everyday use. The baby bed provides a snug sleeping environment, the sleeping bag keeps the baby warm and secure, and the carry nest allows easy mobility, making it an ideal all-in-one solution for new parents.\r\n\r\nKey Features:\r\n\r\nSuitable for newborns\r\n\r\nMulti-functional: Baby bed, sleeping bag & carry nest\r\n\r\nSoft, breathable, and skin-friendly material\r\n\r\nLightweight and portable\r\n\r\nEasy to clean and maintain\r\n\r\nStylish blue color', 59.00, 59.00, 46, '1756190419_LuvLap 3 in 1 Baby Bed, Sleeping Bag & Carry Nest (Blue, New Born).jpg', '2025-08-26 06:40:19', 0.00, 0),
(57, 61, 'Maate Baby Travel Bag (Brown)', '1.2 kg', 'A spacious and stylish brown diaper bag designed for parents on the go. It features multiple insulated pockets for bottles, a waterproof interior, a changing mat, and durable, easy-to-clean material. With adjustable straps, it can be carried as a backpack or over the shoulder, making it the perfect companion for day trips, travel, and everyday errands.', 25.00, 30.00, 50, '1756190660_Maate Baby Travel Bag (Brown).jpg', '2025-08-26 06:44:20', 0.00, 0),
(58, 61, 'Nestle NAN PRO Powder Infant Formula (Upto 6 months - Stage 1)', '800 g', 'A nutritionally complete, iron-fortified infant formula designed for babies up to 6 months old. NAN PRO is inspired by the nutritional qualities of breast milk and contains OPTI PRO, a protein blend optimized for healthy growth and development. It includes essential nutrients like DHA and ARA for brain and eye development, and is easy to digest. This Stage 1 formula is a trusted solution for formula-feeding or supplementing.', 18.00, 34.00, 48, '1756191922_Nestle NAN PRO Powder Infant Formula (Upto 6 months - Stage 1).jpg', '2025-08-26 07:05:22', 0.00, 0),
(59, 61, 'Oyo Baby Care Gift Set', '1.5 kg', 'A beautifully packaged gift set containing a curated selection of gentle, natural-ingredient baby care products. This set typically includes baby shampoo, body wash, massage oil, talc-free powder, and a soothing cream. Presented in an attractive box, it is the perfect gift for a baby shower, newborn celebration, or first birthday. All products are dermatologically tested and made with mild formulas suitable for a baby\'s delicate skin.', 22.00, 35.00, 26, '1756192308_Oyo Baby Care Gift Set.jpg', '2025-08-26 07:11:48', 0.00, 0),
(60, 61, 'Little\'s Baby Wipes', '800 g', 'Gentle, soft, and thick baby wipes ideal for sensitive skin. Enriched with aloe vera, vitamin E, and chamomile to cleanse and moisturize while protecting against rashes. These alcohol-free and paraben-free wipes are strong, durable, and perfect for diaper changes, cleaning hands and face, and general messes. Comes in a convenient flip-top pack for easy access.', 10.00, 20.00, 11, '', '2025-08-26 07:13:24', 0.00, 0),
(61, 61, 'LuvLap Moisturising Baby Wipes with Aloe Vera', '900 g', 'Extra soft and gentle baby wipes infused with Aloe Vera and Vitamin E. Designed for a baby\'s delicate and sensitive skin, these wipes provide effective cleaning with a moisturizing touch. They are alcohol-free, paraben-free, and dermatologically tested to prevent rashes and irritation. Perfect for diaper changes, cleaning hands and face, and during mealtimes. The sturdy packaging ensures wipes are moist and easy to dispense.', 10.00, 20.00, 15, '1756192478_LuvLap Moisturising Baby Wipes with Aloe Vera.jpg', '2025-08-26 07:14:38', 0.00, 0),
(62, 61, 'Chicco Gentle Body Baby Wash & Shampoo', '500 g', 'Extra soft and gentle baby wipes infused with Aloe Vera and Vitamin E. Designed for a baby\'s delicate and sensitive skin, these wipes provide effective cleaning with a moisturizing touch. They are alcohol-free, paraben-free, and dermatologically tested to prevent rashes and irritation. Perfect for diaper changes, cleaning hands and face, and during mealtimes. The sturdy packaging ensures wipes are moist and easy to dispense.', 25.00, 35.00, 6, '1756192876_Chicco Gentle Body Baby Wash & Shampoo.jpg', '2025-08-26 07:21:16', 0.00, 0),
(63, 61, 'Himalaya Gentle Baby Wash', '400 ml', 'A gentle, soap-free and pH-balanced baby wash that cleanses your baby\'s delicate skin without stripping its natural moisture. Formulated with natural ingredients like Indian Gooseberry (Amla) and Liquorice, it soothes the skin and provides antioxidant protection. The tear-free formula is dermatologically tested and safe for daily use on newborns and babies with sensitive skin.', 90.00, 95.00, 28, '1756194457_Himalaya Gentle Baby Wash.jpg', '2025-08-26 07:47:37', 0.00, 0),
(64, 61, 'Oyo Baby Blanket (Star Blue)', '0.6 kg', 'A soft, cozy, and lightweight baby blanket made from high-quality, hypoallergenic material. Features a charming star pattern in soothing shades of blue. Perfect for swaddling, stroller rides, tummy time, or as a comforting nap-time companion. The blanket is machine washable, retains its softness after washing, and provides just the right amount of warmth for a baby', 500.00, 600.00, 24, '1756194600_Oyo Baby Blanket (Star Blue).jpg', '2025-08-26 07:50:00', 0.00, 0),
(67, 41, 'Cadbury Oreo Original Vanilla Sandwich Cream Biscuits 481.25 g - Jumbo Pack', '481.25 g', 'The classic and iconic sandwich biscuit, now in a giant family-sized pack. Features two layers of rich chocolatey wafers with a sweet and creamy vanilla filling in the center. Perfect for sharing with family and friends, dunking in milk, or enjoying as a treat. This jumbo pack offers great value for Oreo lovers.', 35.00, 55.00, 69, '1756194936_Cadbury Oreo Original Vanilla Sandwich Cream Biscuits 481.25 g - Jumbo Pack.jpg', '2025-08-26 07:55:36', 0.00, 0),
(69, 41, 'Sunfeast Dark Fantasy Choco Creme Center Filled Biscuits (3 x 83 g)', '83 g', 'Indulgent, premium biscuits with a luxurious chocolate cream center. Each biscuit is made from rich, dark chocolate and is enrobed in an even layer of exquisite chocolate for a truly decadent experience. The pack contains three individual 83g packs, perfect for sharing or keeping one for yourself. A perfect treat for chocolate lovers.', 70.00, 75.00, 9, '1756195277_Sunfeast Dark Fantasy Choco Creme Center Filled Biscuits (3 x 83 g).jpg', '2025-08-26 08:01:17', 0.00, 0),
(70, 41, 'Parle-G Glucose Biscuit', '100 g', 'India\'s favorite and iconic glucose biscuits. Parle-G is known for its classic taste and provides instant energy. This pack contains two individual 100g packs, making it convenient and great value. Loved by generations for its wholesome and mildly sweet flavor, it\'s the perfect snack for children and adults alike, ideal with tea, milk, or on its own.', 5.00, 10.00, 200, '1756195450_Parle-G Glucose Biscuit - Pack of 2.jpg', '2025-08-26 08:04:10', 0.00, 0),
(71, 41, 'Britannia Marie Gold Marie Biscuits', '300 g', 'A classic, light, and crispy tea biscuit made from refined wheat flour. Britannia Marie Gold is known for its mild sweetness and golden bake, making it the perfect accompaniment to tea or coffee. It is also a versatile biscuit that can be used in desserts like cheesecake bases or simply enjoyed on its own as a light snack.', 6.00, 10.00, 210, '1756195521_Britannia Marie Gold Marie Biscuits.jpg', '2025-08-26 08:05:21', 0.00, 0),
(72, 41, 'Britannia Little Hearts Classic Biscuit', '75 g', 'Sweet, crunchy, and irresistibly cute heart-shaped biscuits with a classic sugary taste. A beloved snack for kids and adults alike, perfect for lunchboxes, parties, or as a light treat. Their fun shape and mild sweetness make them a perennial favorite.', 15.00, 15.00, 15, '1756195641_Britannia Little Hearts Classic Biscuit.jpg', '2025-08-26 08:07:21', 0.00, 0),
(73, 42, 'Pillsbury Chocolate Cooker Cake Mix', '400 g', 'A convenient and easy-to-use cake mix specially formulated to bake a perfect chocolate cake in a pressure cooker or pot. Just add water, oil, and eggs (as per package instructions) to the rich chocolate powder, mix, and bake. It yields a moist, fluffy, and decadently chocolatey cake every time, making it ideal for quick desserts, birthdays, or unexpected cravings without needing an oven.', 45.00, 55.00, 65, '1756195755_Pillsbury Chocolate Cooker Cake Mix.jpg', '2025-08-26 08:09:15', 0.00, 0),
(74, 42, 'Slurrp Farm Banana Chocochip Pancake Mix', '200 g', 'A delicious and healthy pancake mix made with millets, real banana powder, and chocochips. This ready-to-mix powder requires you to just add water or milk, making it a quick and easy breakfast or snack option for kids. It contains no preservatives, no maida (refined flour), and is packed with nutrients.', 180.00, 210.00, 32, '1756195853_Slurrp Farm Banana Chocochip Pancake Mix.jpg', '2025-08-26 08:10:53', 0.00, 0),
(75, 42, 'MTR Gulab Jamun Mix', '500 g', 'A classic and easy-to-use mix to make soft, spongy, and delicious gulab jamuns at home. The pack contains a pre-mixed blend to shape the jamuns and a separate pouch of flavored sugar syrup mix. Just add water to the mix, fry the jamuns, and soak them in the prepared syrup for a traditional Indian dessert.', 85.00, 150.00, 55, '1756195930_MTR Gulab Jamun Dessert Mix.jpg', '2025-08-26 08:12:10', 0.00, 0),
(76, 42, 'Snapin Oregano', '30 g', 'Snapin Oregano   A delicious and crunchy snack with the classic flavor of oregano herbs. These baked or fried munchies are perfect for tea time, parties, or as a quick snack. They are a great vegetarian option and are loved by both kids and adults.', 20.00, 30.00, 5, '1756196011_Snapin Oregano.jpg', '2025-08-26 08:13:31', 0.00, 0),
(77, 42, 'Nongshim Kimchi Ramyun Noodle Soup', '120 g', 'Spicy and flavorful instant noodles inspired by traditional Korean kimchi. Features chewy noodles and a tangy, fermented kimchi-based soup base with a hint of heat. Perfect for a quick, satisfying meal.', 90.00, 180.00, 46, '1756196547_Nongshim Kimchi Ramyun Noodle Soup.jpg', '2025-08-26 08:14:35', 0.00, 0),
(78, 42, 'Ching\'s Secret Schezwan Fried Rice Masala - Pack of 5 2', '125 g', 'A convenient pack of 5 ready-to-use masala sachets to make spicy and flavorful Schezwan Fried Rice at home. Each sachet contains a blend of authentic Schezwan spices, herbs, and sauces. Just stir-fry cooked rice with the masala and vegetables for a restaurant-style Indo-Chinese dish in minutes.\r\n₹120 (for the pack of 5)', 125.00, 120.00, 12, '1756196146_Ching\'s Secret Schezwan Fried Rice Masala - Pack of 5 2.jpg', '2025-08-26 08:15:46', 0.00, 0),
(79, 42, 'Maggi Masala - 2 Minutes Instant Noodles', '70 g', 'Maggi Masala Noodles is India\'s most beloved instant noodle brand, known for its iconic taste, convenience, and emotional connect. Made from finely ground whole wheat, these noodles cook in just 2 minutes. Each pack includes a signature Masala Tastemaker sachet containing a blend of aromatic spices, herbs, and flavors that deliver a uniquely satisfying and mildly spicy taste. Perfect for quick hunger fixes, rainy-day snacks, or even creative recipes like Maggi sandwiches, burgers, or biryani. A timeless comfort food for all ages.\r\n\r\nKey Features:\r\n\r\nQuick & easy to prepare\r\n\r\nIconic masala flavor\r\n\r\nVegetarian\r\n\r\nNo added MSG*\r\n\r\nVersatile usage in recipes', 10.00, 15.00, 250, '1756196232_Maggi Masala - 2 Minutes Instant Noodles.jpg', '2025-08-26 08:17:12', 0.00, 0),
(80, 42, 'Yu Chilli Manchurian Instant Cup Noodles', '65 g', 'A fiery and flavorful instant cup noodle inspired by Indo-Chinese cuisine. These noodles deliver the bold taste of Chilli Manchurian—spicy, tangy, and slightly sweet—with a convenient ready-to-eat format. Just add hot water, wait a few minutes, and enjoy! The cup includes pre-cooked noodles, a savory powder masala, and often a separate oil or sauce sachet for an authentic street-food experience. Perfect for on-the-go meals, late-night cravings, or quick snacks.\r\n\r\nNo cooking required—just add hot water\r\n\r\nSpicy Chilli Manchurian flavor\r\n\r\nVegetarian\r\n\r\nPortable cup packaging', 30.00, 30.00, 60, '1756196331_Yu Chilli Manchurian Instant Cup Noodles.jpg', '2025-08-26 08:18:51', 0.00, 0),
(81, 42, 'Tata Sampann Yumside Cheesy Pasta With Black Olives - Ready to Eat', '130 g', 'A delicious and convenient ready-to-eat pasta meal from Tata Sampann\'s Yumside range. This product features perfectly cooked pasta in a rich, creamy cheese sauce with bursts of flavorful black olives. It is sterilized and vacuum-packed to retain freshness and taste without preservatives. Simply heat the pouch in boiling water for 5-7 minutes or microwave (after transferring to a microwave-safe bowl), and enjoy a restaurant-style meal instantly. Ideal for busy professionals, students, or as a quick snack.\r\n\r\nKey Features:\r\n\r\nNo added preservatives or artificial flavors\r\n\r\nRich cheesy sauce with real black olives\r\n\r\nSterilized for safety and longer shelf life\r\n\r\nVegetarian', 85.00, 110.00, 24, '1756196408_Tata Sampann Yumside Cheesy Pasta With Black Olives - Ready to Eat.jpg', '2025-08-26 08:20:08', 0.00, 0),
(82, 42, 'Knorr International Italian Mushroom Soup', '66 g', 'No added MSG*\r\n\r\nRich umami flavor from real mushrooms\r\n\r\nCreamy texture\r\n\r\nVegetarian\r\n\r\nQuick preparation (ready in 4-5 minutes)', 110.00, 100.00, 90, '1756196483_Knorr International Italian Mushroom Soup.jpg', '2025-08-26 08:21:23', 0.00, 0),
(83, 43, 'Godrej Real Good Chicken Curry Cut', '500 g', 'Fresh, high-quality chicken curry cuts from Godrej Real Good, known for their commitment to hygiene and quality. The chicken is sourced from trusted farms, processed in state-of-the-art facilities, and packed to retain freshness. Curry cuts include a mix of bone-in pieces like legs, thighs, and breast chunks, perfect for preparing Indian curries, gravies, biryanis, and stir-fries.', 200.00, 350.00, 10, '1756196690_Godrej Real Good Chicken Curry Cut.jpg', '2025-08-26 08:24:50', 0.00, 0),
(84, 43, 'Sumeru Five Senses Prawns Medium (Frozen)', '500 g', 'High-quality, frozen medium-sized prawns from Sumeru Five Senses, known for their premium seafood products. These prawns are sustainably sourced, cleaned, and individually quick-frozen (IQF) to lock in freshness, flavor, and nutrients. Perfect for curries, stir-fries, grills, or appetizers. The medium size (approx. 41-50 count per 500g) is versatile for various recipes.\r\n\r\nKey Features:\r\n\r\nIndividually Quick-Frozen (IQF) for convenience\r\n\r\nSustainably sourced\r\n\r\nRich in protein and omega-3', 450.00, 750.00, 6, '1756196775_Sumeru Five Senses Prawns Medium (Frozen).jpg', '2025-08-26 08:26:15', 0.00, 0),
(85, 44, 'Gala Broom and Jhadu', '50 g', 'Lightweight yet sturdy plastic construction\r\n\r\nSynthetic bristles for effective sweeping\r\n\r\nRust-proof and water-resistant\r\n\r\nEasy to clean and maintain\r\n\r\nErgonomically designed handles', 120.00, 120.00, 48, '1756196884_Gala Broom and Jhadu (Plastic Sticks).jpg', '2025-08-26 08:28:04', 0.00, 0),
(86, 44, 'Gala No Dust 90 cm Broom and Jhadu', '60 cm', 'A lightweight and ergonomic cleaning set featuring a 90 cm long broom with soft, anti-static bristles that trap dust effectively and prevent scattering. The accompanying handheld jhadu is perfect for spot cleaning. Made from durable plastic in blue (broom) and brown (handle/jhadu) colors, this set is ideal for daily use on floors, tiles, and hard surfaces.\r\n\r\nKey Features:\r\n\r\nNo-Dust Technology: Bristles minimize dust flying while sweeping.\r\n\r\nLightweight & Long Handle: Reduces back strain during use.', 150.00, 200.00, 33, '1756196972_Gala No Dust 90 cm Broom and Jhadu (Plastic, Blue & Brown).jpg', '2025-08-26 08:29:32', 0.00, 0),
(87, 44, 'Wheel 2 in 1 Clean & Fresh Detergent Powder', '500 g', '2-in-1 Action: Cleans and freshens fabrics in one step.\r\n\r\nStain Removal: Effective on mud, oil, food, and everyday stains.\r\n\r\nFragrance: Leaves a lingering fresh scent on clothes.\r\n\r\nSkin-Friendly: Mild formula suitable for handwashing.\r\n\r\nUsage: For both handwash and machine wash (top-loading).', 85.00, 120.00, 39, '1756197056_Wheel 2 in 1 Clean & Fresh Detergent Powder.jpg', '2025-08-26 08:30:56', 0.00, 0),
(88, 44, 'Tide Double Power Jasmine & Rose Detergent Powder - Get 1 kg Free', '1 kg', 'A limited-edition variant of Tide’s powerful detergent powder infused with the enchanting fragrance of jasmine and rose. The Double Power formula penetrates deep into fabrics to remove tough stains like dirt, oil, and food, while leaving clothes smelling fresh and floral. This promotional pack includes an extra 1 kg free, offering great value. Suitable for both handwash and machine wash.', 180.00, 200.00, 15, '1756197145_Tide Double Power Jasmine & Rose Detergent Powder - Get 1 kg Free.jpg', '2025-08-26 08:32:25', 0.00, 0),
(89, 44, 'Scotch Brite Stainless Steel Scrubber with 1 Scrub Pad', '10 g', 'Key Features:\r\n\r\nStainless Steel Mesh: Rust-resistant and long-lasting.\r\n\r\nNon-Scratch: Safe for stainless steel, ceramic, and hardened surfaces.\r\n\r\nDual-Action: Scrubber for tough stains + pad for general cleaning.\r\n\r\nErgonomic Handle: Comfortable grip for better control.\r\n\r\nUsage: Ideal for kitchens, sinks, and cookware.', 10.00, 15.00, 56, '1756197219_Scotch Brite Stainless Steel Scrubber with 1 Scrub Pad.jpg', '2025-08-26 08:33:39', 0.00, 0),
(90, 44, 'Pril Lime Grease Fighter Dishwash Gel', '50 ml', 'A powerful dishwashing gel specially formulated to cut through tough grease and stuck-on food. The refreshing lime fragrance leaves dishes sparkling clean and odor-free. Its concentrated formula requires less product per use, making it economical and effective for handwashing dishes. Gentle on hands while tough on grease.', 95.00, 100.00, 24, '1756197297_Pril Lime Grease Fighter Dishwash Gel.jpg', '2025-08-26 08:34:57', 0.00, 0),
(91, 44, 'SaveMore Lemon Dishwash Gel + Dishwashing Tub Combo', '500 ml', 'Dishwashing', 59.00, 69.00, 47, '1756197376_SaveMore Lemon Dishwash Gel (500 ml) + Dishwashing Tub Combo.jpg', '2025-08-26 08:36:16', 0.00, 0),
(92, 44, 'Vim Lemon Dishwash Gel', '500 ml', 'A powerful and effective dishwashing gel infused with natural lemon extract that cuts through tough grease and food stains effortlessly. The refreshing lemon scent leaves dishes and utensils sparkling clean and smelling fresh. The formula is tough on grime yet gentle on hands, making it ideal for everyday use.', 90.00, 175.00, 75, '1756197454_Vim Lemon Dishwash Gel.jpg', '2025-08-26 08:37:34', 0.00, 0),
(95, 45, 'Raw Pressery Coconut Water - Pack of 6', '1 L', 'Cold-Pressed: Retains maximum nutrients and freshness.\r\n\r\n100% Natural: No additives or sweeteners.\r\n\r\nRich in Electrolytes: Perfect for rehydration.\r\n\r\nShelf-Stable: Until opened; best served chilled.\r\n\r\nPack of 6: Convenient for daily use or sharing.\r\n\r\nCost Price per Unit: ₹600 (for the pack of 6)', 50.00, 75.00, 32, '1756197718_Raw Pressery Coconut Water - Pack of 6.jpg', '2025-08-26 08:41:58', 0.00, 0),
(96, 45, 'Sleepy Owl Hazelnut Cold Coffee Can', '10 g', 'A ready-to-drink cold coffee blend infused with rich hazelnut flavor. Made with high-quality coffee beans, milk, and natural hazelnut essence, this beverage offers a smooth, creamy, and indulgent experience. Perfect for coffee lovers seeking a convenient, refreshing pick-me-up at home, work, or on the go.', 10.00, 15.00, 59, '1756197789_Sleepy Owl Hazelnut Cold Coffee Can.jpg', '2025-08-26 08:43:09', 0.00, 0),
(97, 45, 'Nescafe Choco Mocha Cold Coffee', '10 g', 'Cold Coffee', 15.00, 10.00, 247, '1756197896_Nescafe Choco Mocha Cold Coffee.jpg', '2025-08-26 08:44:07', 0.00, 0),
(98, 45, 'Slice Mango Drink', '1.75 l', 'mango', 95.00, 90.00, 23, '1756198194_Slice Mango Drink (1.75 l).jpg', '2025-08-26 08:49:54', 0.00, 0),
(99, 45, 'Raw Pressery Alphonso Mango Drink', '1.5 L', 'A premium pack of six cold-pressed Alphonso mango drinks made from 100% real Alphonso mango pulp, without any added sugar, preservatives, or artificial flavors. This beverage captures the authentic taste and richness of ripe Alphonso mangoes, offering a luxurious and nutritious drinking experience. Ideal for mango lovers seeking a natural, high-quality refreshment.', 90.00, 80.00, 87, '1756198318_Raw Pressery Alphonso Mango Drink - Pack of 6.jpg', '2025-08-26 08:51:58', 0.00, 0),
(100, 45, 'Maaza Mango Drink', '600 ml', 'Maaza ...................................................', 75.00, 70.00, 9, '1756198379_Maaza Mango Drink 600 ml.jpg', '2025-08-26 08:52:59', 0.00, 0),
(103, 45, 'Kinley Soda Water With Extra Punch', '750 ml', 'A refreshing carbonated soda water with an extra burst of fizz and a subtle mineral touch, perfect for mixing with beverages like whiskey, vodka, or mocktails. Its crisp, clean taste enhances drinks without overpowering them. Ideal for parties, gatherings, or everyday use as a mixer or standalone refreshment.\r\n\r\nKey Features:\r\n\r\nExtra Carbonation: Higher fizz for a stronger punch in mixed drinks.\r\n\r\nNeutral Taste: Complements beverages without altering flavor.\r\n\r\nVersatile: Great for cocktails, mocktails, or drinking plain.\r\n\r\nConvenient Packaging: Sealed PET bottle retains fizz.\r\n\r\nZero Calories: No sugar or additives, making it a healthy mixer.', 60.00, 30.00, 55, '1756198625_Kinley Soda Water With Extra Punch.jpg', '2025-08-26 08:57:05', 0.00, 0),
(104, 45, 'Jacob\'s Creek Unvined Shiraz Non-Alcoholic Wine', '750 ml', 'A premium non-alcoholic wine crafted by Jacob\'s Creek, offering the rich and bold flavors of a classic Shiraz without the alcohol. Made from carefully selected grapes, it undergoes a dealcoholization process to retain the authentic wine character, including notes of dark berries, spice, and a smooth finish. Perfect for those who enjoy the taste of wine but avoid alcohol, or for designated drivers.\r\n\r\nKey Features:\r\n\r\nAlcohol-Free: 0.0% ABV, suitable for all occasions.\r\n\r\nAuthentic Shiraz Taste: Bold, fruity, and full-bodied.\r\n\r\nPremium Brand: Backed by Jacob\'s Creek\'s wine expertise.\r\n\r\nVersatile: Pairs well with meals or enjoyed solo.\r\n\r\nHealth-Conscious: Lower calories than traditional wine.', 1500.00, 1200.00, 76, '1756198854_Jacob\'s Creek Unvined Shiraz Non-Alcoholic Wine.jpg', '2025-08-26 09:00:54', 0.00, 0),
(105, 45, 'Patanjali Amla Herbal Juice', '500 ml', 'A natural and nutritious herbal juice made from pure Indian gooseberry (Amla), known for its high Vitamin C content and antioxidant properties. This juice is traditionally used in Ayurveda to support immunity, digestion, and overall health. It has a tangy, refreshing taste and is free from artificial additives, colors, and preservatives.\r\n\r\nKey Features:\r\n\r\n100% Natural Amla Extract: Rich in Vitamin C and antioxidants.\r\n\r\nAyurvedic Formulation: Supports immunity and digestion.\r\n\r\nNo Artificial Additives: Free from preservatives and chemicals.\r\n\r\nHealth Benefits: Boosts energy, improves skin health, and detoxifies.\r\n\r\nUsage: Consume daily (as directed) for best results.', 220.00, 120.00, 12, '1756198975_Patanjali Amla Herbal Juice.jpg', '2025-08-26 09:02:55', 0.00, 0),
(106, 45, 'Kinley Packaged Water', '1 L', 'Purified and mineral-rich packaged drinking water from Kinley, ensuring safety, clarity, and refreshment. Processed through rigorous purification and mineralization, it meets quality standards for everyday hydration. Ideal for travel, offices, homes, and outdoor activities.\r\n\r\nKey Features:\r\n\r\nPurified & Mineral-Enriched: Balanced mineral content for taste and health.\r\n\r\nSafe & Clean: Free from impurities and contaminants.\r\n\r\nSealed Packaging: Tamper-proof bottle for guaranteed freshness.\r\n\r\nConvenient Size: Easy to carry and store.\r\n\r\nVersatile Use: Drinking, cooking, or mixing beverages.', 10.00, 10.00, 100, '1756200029_Kinley Packaged Water.jpg', '2025-08-26 09:20:29', 0.00, 0),
(107, 45, 'Evocus Black Alkaline Water', '1 L', 'A premium alkaline water with a pH level of 8+ and infused with natural electrolytes and minerals. Sourced and processed to maintain high alkalinity, it helps in balancing body pH, improving hydration, and providing antioxidant benefits. The sleek black packaging adds a luxury appeal, making it popular among health-conscious consumers and fitness enthusiasts.\r\n\r\nKey Features:\r\n\r\nHigh Alkalinity (pH 8+): Helps neutralize acidity in the body.\r\n\r\nNatural Electrolytes: Enhances hydration and mineral balance.\r\n\r\nZero Calories, No Sugar: Pure and healthy hydration.\r\n\r\nAntioxidant Properties: Fights free radicals.\r\n\r\nPremium Packaging: Sleek black bottle for visual appeal.', 70.00, 65.00, 99, '1756200109_Evocus Black Alkaline Water.jpg', '2025-08-26 09:21:49', 0.00, 0),
(108, 45, 'Coca-Cola Soft Drink', '750 ml', 'A classic carbonated soft drink with the iconic Coca-Cola taste, delivered in a convenient pack of two 750 ml bottles. Perfect for parties, gatherings, or everyday enjoyment. The crisp, refreshing flavor of Coca-Cola is loved worldwide and pairs well with meals, snacks, or on its own.\r\n\r\nKey Features:\r\n\r\nIconic Taste: The original Coca-Cola flavor.\r\n\r\nConvenient Pack: Two bottles for sharing or storage.\r\n\r\nVersatile: Great for parties, meals, or as a treat.\r\n\r\nPackaging: Durable PET bottles for easy handling.\r\n\r\nCaffeine Content: Provides a mild energy boost.', 160.00, 150.00, 100, '1756200193_Coca-Cola Soft Drink (750 ml) - Pack of 2.jpg', '2025-08-26 09:23:13', 0.00, 0),
(109, 45, 'Sting Energy Drink', '250 ml', 'Instant Energy: Caffeine and taurine for quick revitalization.\r\n\r\nRefreshing Taste: Available in multiple flavors (e.g., Gold Rush, Berry Blast).\r\n\r\nPortable Size: Convenient for on-the-go consumption.\r\n\r\nB-Vitamins: Supports metabolism and energy production.\r\n\r\nAffordable: Budget-friendly energy drink option.', 35.00, 30.00, 99, '1756200304_Sting Energy Drink (250 ml).jpg', '2025-08-26 09:25:04', 0.00, 0),
(110, 46, 'iD Idli & Dosa Batter -', '500 g', 'A ready-to-use fermented batter made from a blend of high-quality rice and urad dal (black gram). Perfect for making soft idlis and crispy dosas instantly. The batter is naturally fermented, preservative-free, and packed fresh. Just pour and cook—no need to soak, grind, or ferment!\r\n\r\nKey Features:\r\n\r\n100% Natural: No preservatives or artificial additives.\r\n\r\nReady-to-Cook: Saves time and effort.\r\n\r\nVersatile: Ideal for idlis, dosas, uttapams, and more.\r\n\r\nFreshly Packed: Fermented for authentic taste and texture.\r\n\r\nRefrigerate: Shelf life of 5-7 days (check expiry date).', 90.00, 50.00, 109, '1756200419_iD Idli & Dosa Batter - 500 g.jpg', '2025-08-26 09:26:59', 0.00, 0),
(111, 46, 'Britannia Brown Bread', '400 g', 'A nutritious and wholesome brown bread made from whole wheat flour, rich in fiber and essential nutrients. Britannia Brown Bread is soft, tasty, and perfect for health-conscious individuals. Ideal for sandwiches, toast, or as a daily dietary staple.\r\n\r\nKey Features:\r\n\r\nWhole Wheat Goodness: Made with whole wheat flour for added fiber.\r\n\r\nSoft Texture: Freshly baked and preservative-free (within shelf life).\r\n\r\nNutritious: Supports digestive health and provides sustained energy.\r\n\r\nVersatile: Great for sandwiches, toast, or as a side with meals.\r\n\r\nTrusted Brand: Britannia quality assurance.', 75.00, 45.00, 91, '1756200487_Britannia Brown Bread.jpg', '2025-08-26 09:28:07', 0.00, 0),
(112, 46, 'MOM - Meal Of The Moment Ghee Rava Upma With Bhujia', '150 g', 'A convenient and ready-to-eat instant Upma mix made with semolina (rava), ghee, and spices, topped with crunchy bhujia for added texture and flavor. Just add hot water, wait 5 minutes, and enjoy a traditional South Indian-style breakfast or snack anytime. Perfect for busy mornings, travel, or quick meals.\r\n\r\nKey Features:\r\n\r\nReady in 5 Minutes: Just add hot water and stir.\r\n\r\nRich Ghee Flavor: Authentic taste with the aroma of ghee.\r\n\r\nCrunchy Bhujia Topping: Adds texture and zest.\r\n\r\nNo Preservatives: Made with natural ingredients.\r\n\r\nVegetarian & Portable: Ideal for on-the-go meals.', 120.00, 100.00, 23, '1756200578_MOM - Meal Of The Moment Ghee Rava Upma With Bhujia.jpg', '2025-08-26 09:29:38', 0.00, 0),
(113, 46, 'Amul Lite Milk Fat Spread', '500 g', 'A lighter version of Amul\'s classic butter spread, made with reduced milk fat (typically 40% milk fat compared to regular butter). It is creamy, easy to spread, and perfect for toast, sandwiches, parathas, and cooking. Offers a rich buttery taste with fewer calories, catering to health-conscious consumers.\r\n\r\nKey Features:\r\n\r\nReduced Fat: Lower milk fat content for a healthier option.\r\n\r\nCreamy & Spreadable: Soft texture straight from the fridge.\r\n\r\nVersatile: Ideal for cooking, baking, or spreading.\r\n\r\nRich Taste: Retains the authentic Amul buttery flavor.\r\n\r\nTrusted Brand: From the house of Amul.', 100.00, 99.00, 99, '1756200648_Amul Lite Milk Fat Spread.jpg', '2025-08-26 09:30:48', 0.00, 0),
(114, 46, 'Amul Salted Butter', '100 g', 'A classic, creamy, and delicious salted butter made from fresh milk. Amul Salted Butter is perfect for spreading on bread, toast, parathas, or using in cooking and baking. It adds a rich, savory flavor to dishes and is a staple in Indian households.\r\n\r\nKey Features:\r\n\r\nCreamy Texture: Smooth and easy to spread.\r\n\r\nSalted Flavor: Enhances taste with a balanced saltiness.\r\n\r\nVersatile: Ideal for cooking, baking, or as a spread.\r\n\r\nTrusted Quality: Made from fresh milk by Amul.\r\n\r\nPackaging: Foil-wrapped for freshness.', 85.00, 50.00, 64, '1756200718_Amul Salted Butter.jpg', '2025-08-26 09:31:58', 0.00, 0),
(115, 46, 'Amul Unsalted Butter', '100 g', 'Pure, creamy butter made from fresh milk without added salt. Amul Unsalted Butter is ideal for cooking, baking, and spreading, offering a natural, rich dairy flavor. It is a preferred choice for recipes requiring precise control of salt content, such as cakes, cookies, and sauces.\r\n\r\nKey Features:\r\n\r\nNo Added Salt: Pure butterfat with a natural creamy taste.\r\n\r\nVersatile: Perfect for baking, cooking, and spreading.\r\n\r\nHigh-Quality: Made from fresh milk by Amul.\r\n\r\nRich in Flavor: Enhances dishes without overpowering saltiness.\r\n\r\nFreshness: Foil-wrapped to preserve quality.', 90.00, 45.00, 123, '1756200818_Amul Unsalted Butter.jpg', '2025-08-26 09:33:38', 0.00, 0),
(116, 46, 'Amulya Dairy Whitener', '500 g', 'A high-quality dairy whitener made from fresh milk, designed to blend seamlessly into hot beverages like tea and coffee. It provides a rich, creamy texture and enhances the flavor of your drinks without curdling. Amulya Dairy Whitener is also versatile for use in desserts, sweets, and cooking.\r\n\r\nKey Features:\r\n\r\nRich & Creamy: Dissolves instantly in hot liquids.\r\n\r\nNo Curdling: Stable in high temperatures.\r\n\r\nVersatile: Ideal for beverages, desserts, and cooking.\r\n\r\nLong Shelf Life: Packed to retain freshness.\r\n\r\nTrusted Brand: From the house of Amul.', 250.00, 200.00, 16, '1756200939_Amulya Dairy Whitener.jpg', '2025-08-26 09:35:39', 0.00, 0),
(117, 46, 'Mother Dairy - Dairy Whitener', '500 g', 'A premium dairy whitener made from pure milk, designed to dissolve instantly in hot beverages like tea and coffee. It adds a rich, creamy texture and enhances the flavor without curdling. Ideal for making sweets, desserts, and creamy gravies. Trusted for its consistent quality and freshness.\r\n\r\nKey Features:\r\n\r\nInstant Dissolving: Blends smoothly in hot liquids.\r\n\r\nRich Creaminess: Enhances taste and texture of beverages.\r\n\r\nVersatile: Perfect for drinks, desserts, and cooking.\r\n\r\nNo Added Preservatives: Pure and natural.\r\n\r\nTrusted Brand: From Mother Dairy, known for quality dairy products', 250.00, 240.00, 70, '1756201098_Mother Dairy - Dairy Whitener.jpg', '2025-08-26 09:38:18', 0.00, 0),
(118, 46, 'Amul Masti Curd', '400 g', 'A premium dairy whitener made from pure milk, designed to dissolve instantly in hot beverages like tea and coffee. It adds a rich, creamy texture and enhances the flavor without curdling. Ideal for making sweets, desserts, and creamy gravies. Trusted for its consistent quality and freshness.\r\n\r\nKey Features:\r\n\r\nInstant Dissolving: Blends smoothly in hot liquids.\r\n\r\nRich Creaminess: Enhances taste and texture of beverages.\r\n\r\nVersatile: Perfect for drinks, desserts, and cooking.\r\n\r\nNo Added Preservatives: Pure and natural.\r\n\r\nTrusted Brand: From Mother Dairy, known for quality dairy products.', 172.00, 150.00, 34, '1756201178_Amul Masti Curd.jpg', '2025-08-26 09:39:38', 0.00, 0),
(119, 46, 'epigamia Blueberry Flavoured Greek Yogurt', '400 g', 'A creamy, high-protein Greek yogurt infused with natural blueberry flavor and real fruit pieces. Epigamia’s yogurt is strained to remove whey, resulting in a thick, rich texture with lower sugar and higher protein content than regular yogurt. Perfect as a healthy snack, breakfast topping, or post-workout refuel.\r\n\r\nKey Features:\r\n\r\nHigh Protein: Supports muscle repair and satiety.\r\n\r\nNatural Blueberry Flavor: Made with real fruit and no artificial sweeteners.\r\n\r\nProbiotic-Rich: Promotes gut health.\r\n\r\nLow Sugar: Healthier alternative to flavored yogurts.\r\n\r\nGluten-Free: Suitable for sensitive diets.', 75.00, 65.00, 44, '1756201267_epigamia Blueberry Flavoured Greek Yogurt.jpg', '2025-08-26 09:41:07', 0.00, 0),
(120, 46, 'Milky Mist Farm Fresh Curd', '250 ml', 'and desserts. It is free from artificial preservatives and rich in probiotics for gut health.\r\n\r\nKey Features:\r\n\r\nFarm Fresh: Made from pure, high-grade milk.\r\n\r\nCreamy Texture: Smooth and consistent.\r\n\r\nProbiotic-Rich: Supports digestion and immunity.\r\n\r\nVersatile: Ideal for cooking, baking, or as a snack.', 92.00, 90.00, 14, '1756201340_Milky Mist Farm Fresh Curd.jpg', '2025-08-26 09:42:20', 0.00, 0),
(121, 46, 'Delfrez Nutri White Eggs', '6 eggs (approx. 300-330 g)', 'Nutrient-rich white eggs sourced from healthy, farm-raised hens. These eggs are packed with high-quality protein, vitamins, and minerals, making them ideal for daily consumption, baking, cooking, or fitness diets. The shells are clean and sturdy, with fresh, firm yolks and clear egg whites.\r\n\r\nKey Features:\r\n\r\nHigh Protein: Supports muscle growth and repair.\r\n\r\nRich in Nutrients: Contains vitamins B12, D, and selenium.\r\n\r\nFarm-Fresh: Sourced from hygienic poultry farms.\r\n\r\nVersatile: Perfect for boiling, frying, baking, or omelets.\r\n\r\nTrusted Quality: Hygienically packed and inspected.', 60.00, 59.00, 45, '1756201447_Delfrez Nutri White Eggs.jpg', '2025-08-26 09:44:07', 0.00, 0),
(122, 46, 'Hen Fruit Farm White Eggs (10 pieces)', '10 pieces', 'Fresh, farm-white eggs sourced from healthy, naturally raised hens. These eggs are rich in protein, vitamins (B12, D), and minerals, making them ideal for daily consumption, baking, cooking, or fitness diets. The eggs are hygienically collected, cleaned, and packed to ensure freshness and quality.\r\n\r\nKey Features:\r\n\r\nFarm-Fresh: Sourced from trusted poultry farms.\r\n\r\nHigh Nutritional Value: Rich in protein and essential nutrients.\r\n\r\nVersatile: Perfect for boiling, scrambling, baking, or omelets.\r\n\r\nHygienically Packed: Clean shells and intact quality.\r\n\r\nEconomical Pack: 10 eggs for family use.', 180.00, 150.00, 14, '1756201511_Hen Fruit Farm White Eggs (10 pieces).jpg', '2025-08-26 09:45:11', 0.00, 0),
(123, 46, 'Licious Brown Eggs', '6 eggs (approx. 300-330 g)', 'Premium brown eggs sourced from free-range, healthy hens raised in a natural environment. These eggs are known for their rich, creamy yolks and high nutritional value, including protein, omega-3 fatty acids, vitamins (B12, D, E), and minerals. Ideal for health-conscious consumers, fitness enthusiasts, and culinary use.\r\n\r\nKey Features:\r\n\r\nFree-Range Hens: Ethically sourced from naturally raised birds.\r\n\r\nRich in Nutrients: Higher omega-3 and vitamin content compared to regular eggs.\r\n\r\nCreamy Yolks: Deeper color and richer flavor.\r\n\r\nHygienically Packed: Clean, sturdy shells with guaranteed freshness.\r\n\r\nVersatile: Perfect for boiling, poaching, baking, or gourmet recipes.', 110.00, 100.00, 39, '1756201582_Licious Brown Eggs.jpg', '2025-08-26 09:46:22', 0.00, 0),
(124, 46, 'UPF Healthy Brown Eggs', '6 eggs (approx. 300-330 g)', 'Nutrient-rich brown eggs sourced from hens raised on a natural diet without added hormones or antibiotics. These eggs are packed with high-quality protein, vitamins (B12, D), omega-3 fatty acids, and minerals. Known for their robust shells and vibrant yolks, they are ideal for health-conscious families, cooking, and fitness diets.\r\n\r\nKey Features:\r\n\r\nNatural Diet Hens: No added hormones or antibiotics.\r\n\r\nHigh Nutritional Value: Rich in protein, omega-3, and vitamins.\r\n\r\nFresh & Hygienic: Clean, sturdy shells with firm yolks.\r\n\r\nVersatile: Perfect for boiling, frying, baking, or salads.\r\n\r\nTrusted Quality: Sourced from certified farms.', 95.00, 90.00, 11, '1756201967_UPF Healthy Brown Eggs.jpg', '2025-08-26 09:52:47', 0.00, 0),
(125, 46, 'Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3', '3 × 30 ml (Total: 90 ml)', 'A premium ready-to-drink milkshake infused with rich Belgian chocolate. Part of the Dark Fantasy range, this milkshake offers a decadent, creamy, and indulgent experience. Each bottle is conveniently sized for on-the-go consumption, making it perfect for chocolate lovers seeking a quick luxury treat.\r\n\r\nKey Features:\r\n\r\nBelgian Chocolate: Premium quality cocoa for a rich flavor.\r\n\r\nCreamy Texture: Smooth and velvety consistency.\r\n\r\nReady-to-Drink: No preparation needed—chill and enjoy.', 150.00, 149.00, 23, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3.jpg', '2025-08-26 09:54:35', 0.00, 0),
(126, 46, 'Amul Kool Rose Flavoured Milk', '250 ml', 'A refreshing and sweet rose-flavored milk drink from Amul Kool. Made with real milk and natural rose essence, it offers a unique floral taste that is both nostalgic and delightful. Perfect for kids and adults alike, it is chilled and served best as a quick beverage or during summers.\r\n\r\nKey Features:\r\n\r\nUnique Rose Flavor: Sweet and aromatic with natural essence.\r\n\r\nMade with Real Milk: Provides calcium and nutrients.\r\n\r\nReady-to-Drink: No preparation needed—chill and enjoy.\r\n\r\nKid-Friendly: Loved by children for its sweet taste.\r\n\r\nPortable Packaging: Convenient for on-the-go consumption.', 25.00, 20.00, 38, '1756202148_Amul Kool Rose Flavoured Milk.jpg', '2025-08-26 09:55:48', 0.00, 0),
(127, 46, 'RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2', '2 × 35 g (Total: 70 g)', 'A high-protein nutrition bar coated with delicious chocolate, designed for health-conscious individuals, fitness enthusiasts, and those seeking a nutritious snack. Each bar is packed with protein, fiber, and essential vitamins/minerals, making it ideal for post-workout recovery, meal replacement, or on-the-go energy. The pack of 2 offers convenience and value.\r\n\r\nKey Features:\r\n\r\nHigh Protein: Supports muscle repair and satiety.\r\n\r\nChocolate Coating: Delicious taste without compromising health goals.\r\n\r\nNo Added Sugar: Sweetened naturally (check label for specifics).\r\n\r\nRich in Fiber: Aids digestion and keeps you full longer.\r\n\r\nPack of 2: Perfect for daily use or sharing.', 120.00, 100.00, 90, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2.jpg', '2025-08-26 09:58:55', 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`) VALUES
(5, 50, '1756187750_68ad4c66e7371.png', '2025-08-26 05:55:50'),
(6, 50, '1756187750_68ad4c66eba65.png', '2025-08-26 05:55:50'),
(7, 50, '1756187750_68ad4c66ec497.png', '2025-08-26 05:55:50'),
(8, 50, '1756187750_68ad4c66eeb6c.png', '2025-08-26 05:55:50'),
(9, 29, '1756188818_68ad5092d36b3.jpg', '2025-08-26 06:13:38'),
(10, 29, '1756188818_68ad5092d7231.jpg', '2025-08-26 06:13:38'),
(11, 29, '1756188818_68ad5092d820f.jpg', '2025-08-26 06:13:38'),
(12, 29, '1756188818_68ad5092d9266.jpg', '2025-08-26 06:13:38'),
(13, 29, '1756188818_68ad5092da010.jpg', '2025-08-26 06:13:38'),
(14, 30, '1756188880_68ad50d0d8205.jpg', '2025-08-26 06:14:40'),
(15, 30, '1756188880_68ad50d0da68a.jpg', '2025-08-26 06:14:40'),
(16, 30, '1756188880_68ad50d0db831.jpg', '2025-08-26 06:14:40'),
(17, 31, '1756188940_68ad510cac537.jpg', '2025-08-26 06:15:40'),
(18, 31, '1756188940_68ad510cacd76.jpg', '2025-08-26 06:15:40'),
(19, 31, '1756188940_68ad510cad577.jpg', '2025-08-26 06:15:40'),
(20, 32, '1756188983_68ad513705671.jpg', '2025-08-26 06:16:23'),
(21, 32, '1756188983_68ad513706667.jpg', '2025-08-26 06:16:23'),
(22, 32, '1756188983_68ad513707128.jpg', '2025-08-26 06:16:23'),
(23, 33, '1756189037_68ad516d5f4e0.jpg', '2025-08-26 06:17:17'),
(24, 33, '1756189037_68ad516d60a1b.jpg', '2025-08-26 06:17:17'),
(25, 33, '1756189037_68ad516d61491.jpg', '2025-08-26 06:17:17'),
(26, 33, '1756189037_68ad516d61de6.jpg', '2025-08-26 06:17:17'),
(27, 34, '1756189072_68ad519066f89.jpg', '2025-08-26 06:17:52'),
(28, 34, '1756189072_68ad519069d8d.jpg', '2025-08-26 06:17:52'),
(29, 34, '1756189072_68ad51906a7a9.jpg', '2025-08-26 06:17:52'),
(30, 34, '1756189072_68ad51906b00d.jpg', '2025-08-26 06:17:52'),
(31, 35, '1756189099_68ad51abc5938.jpg', '2025-08-26 06:18:19'),
(32, 35, '1756189099_68ad51abc64aa.jpg', '2025-08-26 06:18:19'),
(33, 35, '1756189099_68ad51abc7292.jpg', '2025-08-26 06:18:19'),
(34, 35, '1756189099_68ad51abc7cc2.jpg', '2025-08-26 06:18:19'),
(35, 36, '1756189137_68ad51d1d37e1.jpg', '2025-08-26 06:18:57'),
(36, 37, '1756189186_68ad5202a7960.jpg', '2025-08-26 06:19:46'),
(37, 37, '1756189186_68ad5202a846d.jpg', '2025-08-26 06:19:46'),
(38, 37, '1756189186_68ad5202a90ae.jpg', '2025-08-26 06:19:46'),
(39, 37, '1756189186_68ad5202a9e32.jpg', '2025-08-26 06:19:46'),
(40, 37, '1756189186_68ad5202aa6cb.jpg', '2025-08-26 06:19:46'),
(41, 39, '1756189236_68ad52344ecee.jpg', '2025-08-26 06:20:36'),
(42, 39, '1756189236_68ad52344fc36.jpg', '2025-08-26 06:20:36'),
(43, 39, '1756189236_68ad5234507f0.jpg', '2025-08-26 06:20:36'),
(44, 39, '1756189236_68ad5234518ff.jpg', '2025-08-26 06:20:36'),
(45, 39, '1756189236_68ad5234521f6.jpg', '2025-08-26 06:20:36'),
(46, 39, '1756189236_68ad523452e00.jpg', '2025-08-26 06:20:36'),
(47, 40, '1756189390_68ad52cea9a8d.jpg', '2025-08-26 06:23:10'),
(48, 40, '1756189390_68ad52ceac113.jpg', '2025-08-26 06:23:10'),
(49, 40, '1756189390_68ad52ceacc20.jpg', '2025-08-26 06:23:10'),
(50, 41, '1756189432_68ad52f830734.jpg', '2025-08-26 06:23:52'),
(51, 41, '1756189432_68ad52f8315a4.jpg', '2025-08-26 06:23:52'),
(52, 41, '1756189432_68ad52f832d2d.jpg', '2025-08-26 06:23:52'),
(53, 41, '1756189432_68ad52f833ece.jpg', '2025-08-26 06:23:52'),
(54, 41, '1756189432_68ad52f834f72.jpg', '2025-08-26 06:23:52'),
(55, 41, '1756189432_68ad52f836600.jpg', '2025-08-26 06:23:52'),
(56, 54, '1756189629_13470b.jpg', '2025-08-26 06:27:09'),
(57, 54, '1756189629_13470c.jpg', '2025-08-26 06:27:09'),
(58, 54, '1756189629_13470d.jpg', '2025-08-26 06:27:09'),
(59, 54, '1756189629_Organic Tattva Organic Urad Dal (Dhuli).jpg', '2025-08-26 06:27:09'),
(60, 55, '1756190040_3afc28d4-220a-4469-b83c-3c8e9aece226.jpg', '2025-08-26 06:34:00'),
(61, 55, '1756190040_61bc5160-e320-4bc0-a108-b3948771a2e0.jpg', '2025-08-26 06:34:00'),
(62, 55, '1756190040_3092889b-f8b0-4836-ac55-2e0a71b863d6.jpg', '2025-08-26 06:34:00'),
(63, 55, '1756190040_a33c17c7-3cc9-4312-8b42-6257eb637c78.jpg', '2025-08-26 06:34:00'),
(64, 55, '1756190040_Millets & More Cheese Millet Bhel.jpg', '2025-08-26 06:34:00'),
(65, 56, '1756190419_6d4d5593-4aa3-4c28-bfbd-72ccb28d3906.jpg', '2025-08-26 06:40:19'),
(66, 56, '1756190419_32a83afd-f8a8-4231-87f3-15655d7091b9.jpg', '2025-08-26 06:40:19'),
(67, 56, '1756190419_54f1489d-e796-469b-999d-f09609a85e72.jpg', '2025-08-26 06:40:19'),
(68, 56, '1756190419_c7590fde-61f6-4bf5-933f-288087effc45.jpg', '2025-08-26 06:40:19'),
(69, 57, '1756190660_539773a.jpg', '2025-08-26 06:44:20'),
(70, 57, '1756190660_539773b.jpg', '2025-08-26 06:44:20'),
(71, 57, '1756190660_539773c.jpg', '2025-08-26 06:44:20'),
(72, 57, '1756190660_539773d.jpg', '2025-08-26 06:44:20'),
(73, 57, '1756190660_539773e.jpg', '2025-08-26 06:44:20'),
(74, 57, '1756190660_Maate Baby Travel Bag (Brown).jpg', '2025-08-26 06:44:20'),
(75, 58, '1756191922_11416b.jpg', '2025-08-26 07:05:22'),
(76, 58, '1756191922_11416c.jpg', '2025-08-26 07:05:22'),
(77, 58, '1756191922_11416d.jpg', '2025-08-26 07:05:22'),
(78, 58, '1756191922_11416e.jpg', '2025-08-26 07:05:22'),
(79, 59, '1756192308_6f974e99-ad8c-47e3-9458-51e488160d97.jpg', '2025-08-26 07:11:48'),
(80, 59, '1756192308_80d33096-5dd9-4a03-becc-9faefc482547.jpg', '2025-08-26 07:11:48'),
(81, 59, '1756192308_90f6f06b-2b15-4dc1-8e6a-3836edcda15e.jpg', '2025-08-26 07:11:48'),
(82, 59, '1756192308_6817fad0-b46a-478e-b8eb-70f9d5339f6f.jpg', '2025-08-26 07:11:48'),
(83, 60, '1756192404_333303b.jpg', '2025-08-26 07:13:24'),
(84, 60, '1756192404_333303c.jpg', '2025-08-26 07:13:24'),
(85, 60, '1756192404_333303d.jpg', '2025-08-26 07:13:24'),
(86, 60, '1756192404_333303e.jpg', '2025-08-26 07:13:24'),
(87, 60, '1756192404_333303f.jpg', '2025-08-26 07:13:24'),
(88, 60, '1756192404_Little\'s Baby Wipes.jpg', '2025-08-26 07:13:24'),
(89, 61, '1756192478_349848b.jpg', '2025-08-26 07:14:38'),
(90, 61, '1756192478_349848c.jpg', '2025-08-26 07:14:38'),
(91, 61, '1756192478_349848d.jpg', '2025-08-26 07:14:38'),
(92, 61, '1756192478_349848e.jpg', '2025-08-26 07:14:38'),
(93, 61, '1756192478_349848f.jpg', '2025-08-26 07:14:38'),
(94, 62, '1756192876_476407a.jpg', '2025-08-26 07:21:16'),
(95, 62, '1756192876_476407b.jpg', '2025-08-26 07:21:16'),
(96, 62, '1756192876_476407c.jpg', '2025-08-26 07:21:16'),
(97, 62, '1756192876_476407d.jpg', '2025-08-26 07:21:16'),
(98, 62, '1756192876_476407f.jpg', '2025-08-26 07:21:16'),
(104, 63, '1756194457_30082b.jpg', '2025-08-26 07:47:37'),
(105, 63, '1756194457_ba6122d9-8359-4ba7-873f-b3cc4e328139.jpg', '2025-08-26 07:47:37'),
(106, 63, '1756194457_Himalaya Gentle Baby Wash.jpg', '2025-08-26 07:47:37'),
(107, 64, '1756194600_4e0766b6-03ac-4a7a-975e-befb6b81f731.jpg', '2025-08-26 07:50:00'),
(108, 64, '1756194600_461e72c7-c5bc-43ec-8800-5e27a7d387f4.jpg', '2025-08-26 07:50:00'),
(109, 64, '1756194600_a331b1fe-51cb-456a-89b4-0ddf4432c05f.jpg', '2025-08-26 07:50:00'),
(110, 64, '1756194600_ab78e299-8d43-4486-a52a-85d02c9b5730.jpg', '2025-08-26 07:50:00'),
(122, 67, '1756194936_7da000d5-44da-4e38-8343-458cb2a19bfc.jpg', '2025-08-26 07:55:36'),
(123, 67, '1756194936_8eabd623-2e6d-4b83-b472-533fa814f9ea.jpg', '2025-08-26 07:55:36'),
(124, 67, '1756194936_bc9dafb7-a230-4754-b365-8b1cfb43730b.jpg', '2025-08-26 07:55:36'),
(125, 67, '1756194936_c1c19c18-c934-428f-8923-c837885f7267.jpg', '2025-08-26 07:55:36'),
(126, 67, '1756194936_Cadbury Oreo Original Vanilla Sandwich Cream Biscuits 481.25 g - Jumbo Pack.jpg', '2025-08-26 07:55:36'),
(127, 67, '1756194936_ffcb1d3f-9baf-4763-b2bc-9645c9448d15.jpg', '2025-08-26 07:55:36'),
(134, 69, '1756195277_0d956ac7-cacf-4346-b1e4-cf946804c42a.jpg', '2025-08-26 08:01:17'),
(135, 69, '1756195277_35bfc81f-05d3-4ebc-9543-c36f37377aaf.jpg', '2025-08-26 08:01:17'),
(136, 69, '1756195277_69d02809-97cd-46f5-b607-e7672f3da09c.jpg', '2025-08-26 08:01:17'),
(137, 69, '1756195277_976606df-d374-467f-9e09-2e73ab1329d4.jpg', '2025-08-26 08:01:17'),
(138, 69, '1756195277_e5adad42-bc0d-401d-8227-1efcd5f6d991.jpg', '2025-08-26 08:01:17'),
(139, 69, '1756195277_Sunfeast Dark Fantasy Choco Creme Center Filled Biscuits (3 x 83 g).jpg', '2025-08-26 08:01:17'),
(140, 70, '1756195450_216251a.jpg', '2025-08-26 08:04:10'),
(141, 70, '1756195450_216251b.jpg', '2025-08-26 08:04:10'),
(142, 70, '1756195450_216251d.jpg', '2025-08-26 08:04:10'),
(143, 70, '1756195450_Parle-G Glucose Biscuit - Pack of 2.jpg', '2025-08-26 08:04:10'),
(144, 71, '1756195548_68ad6adc17040.jpg', '2025-08-26 08:05:48'),
(145, 71, '1756195548_68ad6adc17ea9.jpg', '2025-08-26 08:05:48'),
(146, 71, '1756195548_68ad6adc189f3.jpg', '2025-08-26 08:05:48'),
(147, 72, '1756195641_223327b.jpg', '2025-08-26 08:07:21'),
(148, 72, '1756195641_223327c.jpg', '2025-08-26 08:07:21'),
(149, 72, '1756195641_223327d.jpg', '2025-08-26 08:07:21'),
(150, 72, '1756195641_f25e53d9-2f9f-49c9-8404-97b4fc181792.jpg', '2025-08-26 08:07:21'),
(151, 73, '1756195755_114967b.jpg', '2025-08-26 08:09:15'),
(152, 73, '1756195755_114967c.jpg', '2025-08-26 08:09:15'),
(153, 73, '1756195755_114967d.jpg', '2025-08-26 08:09:15'),
(154, 73, '1756195755_114967e.jpg', '2025-08-26 08:09:15'),
(155, 73, '1756195755_114967f.jpg', '2025-08-26 08:09:15'),
(156, 74, '1756195853_443387b.jpg', '2025-08-26 08:10:53'),
(157, 74, '1756195853_443387c.jpg', '2025-08-26 08:10:53'),
(158, 74, '1756195853_443387d.jpg', '2025-08-26 08:10:53'),
(159, 75, '1756195930_390228b.jpg', '2025-08-26 08:12:10'),
(160, 75, '1756195930_390228c.jpg', '2025-08-26 08:12:10'),
(161, 75, '1756195930_MTR Gulab Jamun Dessert Mix.jpg', '2025-08-26 08:12:10'),
(162, 76, '1756196011_3772b.jpg', '2025-08-26 08:13:31'),
(163, 76, '1756196011_3772c.jpg', '2025-08-26 08:13:31'),
(164, 76, '1756196011_a616d461-5ac3-4fcc-8614-d2e3289c9f27.jpg', '2025-08-26 08:13:31'),
(165, 76, '1756196011_Snapin Oregano.jpg', '2025-08-26 08:13:31'),
(166, 77, '1756196075_268724b.jpg', '2025-08-26 08:14:35'),
(167, 77, '1756196075_bdb24a96-41d7-4207-b087-db55c6359ebb.jpg', '2025-08-26 08:14:35'),
(168, 78, '1756196146_2320e0af-008a-4a44-ae82-fc91b3a1b1d7.jpg', '2025-08-26 08:15:46'),
(169, 78, '1756196146_5885564e-3cda-411b-bea5-0a77a5a08791.jpg', '2025-08-26 08:15:46'),
(170, 78, '1756196146_c633948d-5cb4-450c-8bbd-717ec39a147f.jpg', '2025-08-26 08:15:46'),
(171, 78, '1756196146_Ching\'s Secret Schezwan Fried Rice Masala - Pack of 5.jpg', '2025-08-26 08:15:46'),
(172, 78, '1756196146_effba900-206b-4d27-92cc-54e2b77bf805.jpg', '2025-08-26 08:15:46'),
(173, 79, '1756196232_1e94092e-e80a-432b-a16b-e27bb984e98a.jpg', '2025-08-26 08:17:12'),
(174, 79, '1756196232_8f3e53fb-e544-4698-83bd-5aa08c6f1837.jpg', '2025-08-26 08:17:12'),
(175, 79, '1756196232_438b56f5-f6da-4395-8b1d-743d12466b3b.jpg', '2025-08-26 08:17:12'),
(176, 79, '1756196232_a8c84983-ae12-4954-885d-f676ba89ef62.jpg', '2025-08-26 08:17:12'),
(177, 79, '1756196232_f69a32b2-33f8-46b9-a5db-511fb93aeaab.jpg', '2025-08-26 08:17:12'),
(178, 80, '1756196332_0a170091-a345-4e21-b6c6-c78924f8d552.jpg', '2025-08-26 08:18:52'),
(179, 80, '1756196332_1c419775-260a-45d4-8430-b8d0aaaf2d6a.jpg', '2025-08-26 08:18:52'),
(180, 80, '1756196332_03c77214-b4fb-4a62-bd0c-1225292d249c.jpg', '2025-08-26 08:18:52'),
(181, 80, '1756196332_147069ca-384c-44bd-be14-9f946ebcce4b.jpg', '2025-08-26 08:18:52'),
(182, 80, '1756196332_eaa3a81d-fbf5-457f-a843-5389746189fe.jpg', '2025-08-26 08:18:52'),
(183, 81, '1756196408_8e51f351-988b-4146-b39b-6156266ae43b.jpg', '2025-08-26 08:20:08'),
(184, 81, '1756196408_ca7ada96-9b12-420e-acfa-db2cc61b4bc9.jpg', '2025-08-26 08:20:08'),
(185, 81, '1756196408_fc561a67-442c-4091-8c30-b50e144c30dd.jpg', '2025-08-26 08:20:08'),
(186, 81, '1756196408_ff33ad23-783a-4aaf-a412-a02cf0fdbaf4.jpg', '2025-08-26 08:20:08'),
(187, 82, '1756196483_324293a.jpg', '2025-08-26 08:21:23'),
(188, 82, '1756196483_324293b.jpg', '2025-08-26 08:21:23'),
(189, 82, '1756196483_324293c.jpg', '2025-08-26 08:21:23'),
(190, 83, '1756196690_0ba8b31c-287b-4f36-a17e-2ee25666c25b.jpg', '2025-08-26 08:24:50'),
(191, 83, '1756196690_52382d12-1902-4b8c-b281-f2f4adb79bfb.jpg', '2025-08-26 08:24:50'),
(192, 83, '1756196690_621358d6-09cf-49c9-b4a3-df28265ca47b.jpg', '2025-08-26 08:24:50'),
(193, 83, '1756196690_f319959b-b3c1-44aa-b215-6c8359243ad2.jpg', '2025-08-26 08:24:50'),
(194, 83, '1756196690_Godrej Real Good Chicken Curry Cut.jpg', '2025-08-26 08:24:50'),
(195, 84, '1756196775_12246a.jpg', '2025-08-26 08:26:15'),
(196, 84, '1756196775_12246b.jpg', '2025-08-26 08:26:15'),
(197, 84, '1756196775_Sumeru Five Senses Prawns Medium (Frozen).jpg', '2025-08-26 08:26:15'),
(198, 85, '1756196884_187434a.jpg', '2025-08-26 08:28:04'),
(199, 85, '1756196884_187434b.jpg', '2025-08-26 08:28:04'),
(200, 85, '1756196884_187434c.jpg', '2025-08-26 08:28:04'),
(201, 85, '1756196884_187434d.jpg', '2025-08-26 08:28:04'),
(202, 85, '1756196884_Gala Broom and Jhadu (Plastic Sticks).jpg', '2025-08-26 08:28:04'),
(203, 86, '1756196972_25409b.jpg', '2025-08-26 08:29:32'),
(204, 86, '1756196972_25409c.jpg', '2025-08-26 08:29:32'),
(205, 86, '1756196972_25409d.jpg', '2025-08-26 08:29:32'),
(206, 86, '1756196972_25409e.jpg', '2025-08-26 08:29:32'),
(207, 86, '1756196972_25409f.jpg', '2025-08-26 08:29:32'),
(208, 87, '1756197056_88e56977-462a-4927-b485-4c5186bcbbc5.jpg', '2025-08-26 08:30:56'),
(209, 87, '1756197056_aa0d873f-bbf2-4157-ad73-96491c435dce.jpg', '2025-08-26 08:30:56'),
(210, 87, '1756197056_b7223a0e-0c63-44c7-b2a7-bfe9d11ffb41.jpg', '2025-08-26 08:30:56'),
(211, 88, '1756197145_02a2636a-b2af-4f47-9c64-899025bfc9d9.jpg', '2025-08-26 08:32:25'),
(212, 88, '1756197145_6dee22f2-92e2-4fb8-aa44-494d73844bd9.jpg', '2025-08-26 08:32:25'),
(213, 88, '1756197145_44e3ef5a-235e-4b52-ac29-26bc81804f93.jpg', '2025-08-26 08:32:25'),
(214, 88, '1756197145_867efad9-d09b-426e-a89c-98c80b567137.jpg', '2025-08-26 08:32:25'),
(215, 88, '1756197145_d55e5586-de1a-4f0d-b62b-85ce7e102a65.jpg', '2025-08-26 08:32:25'),
(216, 89, '1756197219_520325a.jpg', '2025-08-26 08:33:39'),
(217, 89, '1756197219_520325b.jpg', '2025-08-26 08:33:39'),
(218, 89, '1756197219_520325c.jpg', '2025-08-26 08:33:39'),
(219, 90, '1756197297_67075a.jpg', '2025-08-26 08:34:57'),
(220, 90, '1756197297_67075b.jpg', '2025-08-26 08:34:57'),
(221, 90, '1756197297_67075c.jpg', '2025-08-26 08:34:57'),
(222, 90, '1756197297_67075d.jpg', '2025-08-26 08:34:57'),
(223, 90, '1756197297_67075e.jpg', '2025-08-26 08:34:57'),
(224, 91, '1756197376_540083b.jpg', '2025-08-26 08:36:16'),
(225, 91, '1756197376_540083c.jpg', '2025-08-26 08:36:16'),
(226, 91, '1756197376_540083d.jpg', '2025-08-26 08:36:16'),
(227, 91, '1756197376_540083e.jpg', '2025-08-26 08:36:16'),
(228, 91, '1756197376_540083g.jpg', '2025-08-26 08:36:16'),
(229, 92, '1756197454_18575a.jpg', '2025-08-26 08:37:34'),
(230, 92, '1756197454_18575c.jpg', '2025-08-26 08:37:34'),
(231, 92, '1756197454_18575d.jpg', '2025-08-26 08:37:34'),
(232, 92, '1756197454_18575e.jpg', '2025-08-26 08:37:34'),
(233, 92, '1756197454_18575f.jpg', '2025-08-26 08:37:34'),
(243, 95, '1756197718_498202a.jpg', '2025-08-26 08:41:58'),
(244, 95, '1756197718_498202b.jpg', '2025-08-26 08:41:58'),
(245, 95, '1756197718_498202c.jpg', '2025-08-26 08:41:58'),
(246, 95, '1756197718_498202d.jpg', '2025-08-26 08:41:58'),
(247, 95, '1756197718_Raw Pressery Coconut Water - Pack of 6.jpg', '2025-08-26 08:41:58'),
(248, 96, '1756197789_239b4c38-bc11-4af1-a559-86107dc4bf39.jpg', '2025-08-26 08:43:09'),
(249, 96, '1756197789_ce2d5151-6650-4b20-82a8-7626021373cc.jpg', '2025-08-26 08:43:09'),
(250, 96, '1756197789_f2fccb77-1b6a-4178-9ebc-820df202434f.jpg', '2025-08-26 08:43:09'),
(251, 96, '1756197789_f03eb054-1d1a-47af-bd78-6655576b01a0.jpg', '2025-08-26 08:43:09'),
(252, 96, '1756197789_f809d056-fed6-4d9a-a768-7b23cce7bf8d.jpg', '2025-08-26 08:43:09'),
(253, 96, '1756197789_Sleepy Owl Hazelnut Cold Coffee Can.jpg', '2025-08-26 08:43:09'),
(254, 97, '1756197847_1c43faa8-fcfc-4ceb-b1e3-b3e18fc04b37.jpg', '2025-08-26 08:44:07'),
(255, 97, '1756197847_7b54503b-c6c9-4088-b950-d0f7a97e90a3.jpg', '2025-08-26 08:44:07'),
(256, 97, '1756197847_73f3bde7-2672-45cd-84d5-9a9efdcda84d.jpg', '2025-08-26 08:44:07'),
(257, 97, '1756197847_085e3d76-e5ad-4ec2-9b51-c65d4bac20b4.jpg', '2025-08-26 08:44:07'),
(258, 97, '1756197847_dd1b7e8f-6522-47d0-985d-0addd9bfc1ce.jpg', '2025-08-26 08:44:07'),
(259, 97, '1756197847_Nescafe Choco Mocha Cold Coffee.jpg', '2025-08-26 08:44:07'),
(260, 98, '1756198194_32790b.jpg', '2025-08-26 08:49:54'),
(261, 98, '1756198194_32790c.jpg', '2025-08-26 08:49:54'),
(262, 99, '1756198318_497156a.jpg', '2025-08-26 08:51:58'),
(263, 99, '1756198318_497156b.jpg', '2025-08-26 08:51:58'),
(264, 99, '1756198318_497156c.jpg', '2025-08-26 08:51:59'),
(265, 99, '1756198319_497156d.jpg', '2025-08-26 08:51:59'),
(266, 100, '1756198379_298b.jpg', '2025-08-26 08:52:59'),
(267, 100, '1756198379_298c.jpg', '2025-08-26 08:52:59'),
(268, 100, '1756198379_298d.jpg', '2025-08-26 08:52:59'),
(269, 100, '1756198379_298e.jpg', '2025-08-26 08:52:59'),
(270, 100, '1756198379_298f.jpg', '2025-08-26 08:52:59'),
(280, 103, '1756198625_122997a.jpg', '2025-08-26 08:57:05'),
(281, 103, '1756198625_122997c (1).jpg', '2025-08-26 08:57:05'),
(282, 103, '1756198625_122997c.jpg', '2025-08-26 08:57:05'),
(283, 103, '1756198625_122997d.jpg', '2025-08-26 08:57:05'),
(284, 104, '1756198854_525989a.jpg', '2025-08-26 09:00:54'),
(285, 104, '1756198854_525989b.jpg', '2025-08-26 09:00:54'),
(286, 104, '1756198854_525989c.jpg', '2025-08-26 09:00:54'),
(287, 104, '1756198854_525989d.jpg', '2025-08-26 09:00:54'),
(288, 104, '1756198854_525989f.jpg', '2025-08-26 09:00:54'),
(289, 105, '1756198975_10519b.jpg', '2025-08-26 09:02:55'),
(290, 105, '1756198975_10519c.jpg', '2025-08-26 09:02:55'),
(291, 105, '1756198975_10519d.jpg', '2025-08-26 09:02:55'),
(292, 106, '1756200029_320c.jpg', '2025-08-26 09:20:29'),
(293, 106, '1756200029_320d.jpg', '2025-08-26 09:20:29'),
(294, 106, '1756200029_320e.jpg', '2025-08-26 09:20:29'),
(295, 106, '1756200029_Kinley Packaged Water.jpg', '2025-08-26 09:20:29'),
(296, 107, '1756200109_526763a.jpg', '2025-08-26 09:21:49'),
(297, 107, '1756200109_526763b.jpg', '2025-08-26 09:21:49'),
(298, 108, '1756200193_396483b.jpg', '2025-08-26 09:23:13'),
(299, 108, '1756200193_396483c.jpg', '2025-08-26 09:23:13'),
(300, 108, '1756200193_396483d.jpg', '2025-08-26 09:23:13'),
(301, 108, '1756200193_396483e.jpg', '2025-08-26 09:23:13'),
(302, 108, '1756200193_396483f.jpg', '2025-08-26 09:23:13'),
(303, 108, '1756200193_396483g.jpg', '2025-08-26 09:23:13'),
(304, 108, '1756200193_396483h.jpg', '2025-08-26 09:23:13'),
(305, 108, '1756200193_396483i.jpg', '2025-08-26 09:23:13'),
(306, 108, '1756200193_Coca-Cola Soft Drink (750 ml) - Pack of 2.jpg', '2025-08-26 09:23:13'),
(307, 109, '1756200304_374687a.jpg', '2025-08-26 09:25:04'),
(308, 109, '1756200304_374687b.jpg', '2025-08-26 09:25:04'),
(309, 109, '1756200304_374687c.jpg', '2025-08-26 09:25:04'),
(310, 110, '1756200419_281454a.jpg', '2025-08-26 09:26:59'),
(311, 110, '1756200419_281454b.jpg', '2025-08-26 09:26:59'),
(312, 110, '1756200419_281454c.jpg', '2025-08-26 09:26:59'),
(313, 111, '1756200487_Britannia Brown Bread 2.jpg', '2025-08-26 09:28:07'),
(314, 111, '1756200487_Britannia Brown Bread 3.jpg', '2025-08-26 09:28:07'),
(315, 111, '1756200487_Britannia Brown Bread 4.jpg', '2025-08-26 09:28:07'),
(316, 111, '1756200487_Britannia Brown Bread 5.jpg', '2025-08-26 09:28:07'),
(317, 111, '1756200487_Britannia Brown Bread.jpg', '2025-08-26 09:28:07'),
(318, 112, '1756200578_539709a.jpg', '2025-08-26 09:29:38'),
(319, 112, '1756200578_539709b.jpg', '2025-08-26 09:29:38'),
(320, 112, '1756200578_539709c.jpg', '2025-08-26 09:29:38'),
(321, 112, '1756200578_539709d.jpg', '2025-08-26 09:29:38'),
(322, 112, '1756200578_MOM - Meal Of The Moment Ghee Rava Upma With Bhujia.jpg', '2025-08-26 09:29:38'),
(323, 113, '1756200648_Amul Lite Milk Fat Spread 1.jpg', '2025-08-26 09:30:48'),
(324, 113, '1756200648_Amul Lite Milk Fat Spread 2.jpg', '2025-08-26 09:30:48'),
(325, 113, '1756200648_Amul Lite Milk Fat Spread 3.jpg', '2025-08-26 09:30:48'),
(326, 113, '1756200648_Amul Lite Milk Fat Spread 4.jpg', '2025-08-26 09:30:48'),
(327, 113, '1756200648_Amul Lite Milk Fat Spread.jpg', '2025-08-26 09:30:48'),
(328, 114, '1756200718_Amul Salted Butter 1.jpg', '2025-08-26 09:31:58'),
(329, 114, '1756200718_Amul Salted Butter 2.jpg', '2025-08-26 09:31:58'),
(330, 114, '1756200718_Amul Salted Butter 3.jpg', '2025-08-26 09:31:58'),
(331, 114, '1756200718_Amul Salted Butter 4.jpg', '2025-08-26 09:31:58'),
(332, 115, '1756200818_Amul Unsalted Butter 1.jpg', '2025-08-26 09:33:38'),
(333, 115, '1756200818_Amul Unsalted Butter 2.jpg', '2025-08-26 09:33:38'),
(334, 116, '1756200939_Amulya Dairy Whitener 2.jpg', '2025-08-26 09:35:39'),
(335, 116, '1756200939_Amulya Dairy Whitener 3.jpg', '2025-08-26 09:35:39'),
(336, 117, '1756201098_Mother Dairy - Dairy Whitener 1.jpg', '2025-08-26 09:38:18'),
(337, 117, '1756201098_Mother Dairy - Dairy Whitener 2.jpg', '2025-08-26 09:38:18'),
(338, 117, '1756201098_Mother Dairy - Dairy Whitener 3.jpg', '2025-08-26 09:38:18'),
(339, 117, '1756201098_Mother Dairy - Dairy Whitener 4.jpg', '2025-08-26 09:38:18'),
(340, 118, '1756201178_Amul Masti Curd 2.jpg', '2025-08-26 09:39:38'),
(341, 119, '1756201267_epigamia Blueberry Flavoured Greek Yogurt 2.jpg', '2025-08-26 09:41:07'),
(342, 119, '1756201267_epigamia Blueberry Flavoured Greek Yogurt 3.jpg', '2025-08-26 09:41:07'),
(343, 119, '1756201267_epigamia Blueberry Flavoured Greek Yogurt 4.jpg', '2025-08-26 09:41:07'),
(344, 119, '1756201267_epigamia Blueberry Flavoured Greek Yogurt 5.jpg', '2025-08-26 09:41:07'),
(345, 119, '1756201267_epigamia Blueberry Flavoured Greek Yogurt 6.jpg', '2025-08-26 09:41:07'),
(346, 120, '1756201340_Milky Mist Farm Fresh Curd 2.jpg', '2025-08-26 09:42:20'),
(347, 120, '1756201340_Milky Mist Farm Fresh Curd 3.jpg', '2025-08-26 09:42:20'),
(348, 120, '1756201340_Milky Mist Farm Fresh Curd 4.jpg', '2025-08-26 09:42:20'),
(349, 120, '1756201340_Milky Mist Farm Fresh Curd 5.jpg', '2025-08-26 09:42:20'),
(350, 121, '1756201447_Delfrez Nutri White Eggs 2.jpg', '2025-08-26 09:44:07'),
(351, 121, '1756201447_Delfrez Nutri White Eggs 3.jpg', '2025-08-26 09:44:07'),
(352, 121, '1756201447_Delfrez Nutri White Eggs 4.jpg', '2025-08-26 09:44:07'),
(353, 121, '1756201447_Delfrez Nutri White Eggs 5.jpg', '2025-08-26 09:44:07'),
(354, 121, '1756201447_Delfrez Nutri White Eggs 6.jpg', '2025-08-26 09:44:07'),
(355, 122, '1756201511_Hen Fruit Farm White Eggs (10 pieces) 2.jpg', '2025-08-26 09:45:11'),
(356, 122, '1756201511_Hen Fruit Farm White Eggs (10 pieces) 3.jpg', '2025-08-26 09:45:11'),
(357, 122, '1756201511_Hen Fruit Farm White Eggs (10 pieces) 4.jpg', '2025-08-26 09:45:11'),
(358, 122, '1756201511_Hen Fruit Farm White Eggs (10 pieces) 5.jpg', '2025-08-26 09:45:11'),
(359, 122, '1756201511_Hen Fruit Farm White Eggs (10 pieces) 6.jpg', '2025-08-26 09:45:11'),
(360, 122, '1756201511_Hen Fruit Farm White Eggs (10 pieces) 7.jpg', '2025-08-26 09:45:11'),
(361, 123, '1756201582_Licious Brown Eggs 2.jpg', '2025-08-26 09:46:22'),
(362, 124, '1756201967_UPF Healthy Brown Eggs 2.jpg', '2025-08-26 09:52:47'),
(363, 124, '1756201967_UPF Healthy Brown Eggs 3.jpg', '2025-08-26 09:52:47'),
(364, 124, '1756201967_UPF Healthy Brown Eggs 4.jpg', '2025-08-26 09:52:47'),
(365, 125, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3 2.jpg', '2025-08-26 09:54:35'),
(366, 125, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3 3.jpg', '2025-08-26 09:54:35'),
(367, 125, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3 4.jpg', '2025-08-26 09:54:35'),
(368, 125, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3 5.jpg', '2025-08-26 09:54:35'),
(369, 125, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 3 6.jpg', '2025-08-26 09:54:35'),
(370, 125, '1756202075_Sunfeast Dark Fantasy Milkshake with Belgian Chocolate - Pack of 7.jpg', '2025-08-26 09:54:35'),
(371, 126, '1756202148_Amul Kool Rose Flavoured Milk 2.jpg', '2025-08-26 09:55:48'),
(372, 126, '1756202148_Amul Kool Rose Flavoured Milk 3.jpg', '2025-08-26 09:55:48'),
(373, 126, '1756202148_Amul Kool Rose Flavoured Milk 4.jpg', '2025-08-26 09:55:48'),
(374, 127, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2 1.jpg', '2025-08-26 09:58:55'),
(375, 127, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2 2.jpg', '2025-08-26 09:58:55'),
(376, 127, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2 3.jpg', '2025-08-26 09:58:55'),
(377, 127, '1756202335_RiteBite Max Protein Daily Choco Classic Nutrition Bar - Pack of 2.jpg', '2025-08-26 09:58:55');

-- --------------------------------------------------------

--
-- Table structure for table `shop_owners`
--

CREATE TABLE `shop_owners` (
  `id` int(11) NOT NULL,
  `owner_name` varchar(100) NOT NULL,
  `shop_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_owners`
--

INSERT INTO `shop_owners` (`id`, `owner_name`, `shop_name`, `email`, `phone_number`, `address`, `password`, `status`, `created_at`) VALUES
(6, 'deepak', 'genral store', 'deepak@gmail.com', '7204245125', 'udupi', '202cb962ac59075b964b07152d234b70', 'rejected', '2025-02-14 09:47:13'),
(8, 'vishal', 'ganesh stores', 'vishal@gmail.com', '7204245125', 'kerla', '827ccb0eea8a706c4c34a16891f84e7b', 'rejected', '2025-02-14 10:39:52'),
(9, 'gaganehswara', 'gagu_store', 'gagu@gmail.com', '7204245125', 'shivaprisad kasaragod', '81dc9bdb52d04dc20036dbd8313ed055', 'pending', '2025-03-21 03:21:59'),
(10, 'shiva', 'more', 'shiva@gmail.com', '9567919865', 'shiva ambar mangalpady', '202cb962ac59075b964b07152d234b70', 'pending', '2025-03-21 06:46:31'),
(11, 'kaushik', 'kaushhh', 'aaa@gmail.com', '8150947767', 'mangalore', '47bce5c74f589f4867dbd57e9ca9f808', 'rejected', '2025-05-08 17:42:34'),
(12, 'kaushik', 'kaushhh', 'tv@gmail.com', '8150947767', 'mangalore', 'c9a1fdac6e082dd89e7173244f34d7b3', 'pending', '2025-05-08 18:00:43'),
(13, 'test', 'testing team', 'test1@gmail.com', '8150947767', 'test department bangalore', '5a105e8b9d40e1329780d62ea2265d8a', 'approved', '2025-05-09 11:20:50'),
(14, 'wdf', 'qwef', 'kaushkaushik1@gmail.com', '8150947767', 'mangalore', '202cb962ac59075b964b07152d234b70', 'pending', '2025-05-16 01:30:26'),
(18, 'test2', 'testing team2', 'test2@gmail.com', '8150947767', 'mangalore', 'ad0234829205b9033196ba818f7a872b', 'rejected', '2025-05-16 01:51:29'),
(19, 'test3', 'test3', 'test3@gmail.com', '333333333333333', 'tumkur', '8ad8757baa8564dc136c1e07507f4a98', 'approved', '2025-05-18 05:25:29'),
(20, 'demo', 'dem', 'demo@gmail.com', '8150947767', 'de', '8ad8757baa8564dc136c1e07507f4a98', 'approved', '2025-05-21 15:15:38'),
(21, 'srinivas', 'srinivas', 'srinivas@gmail.com', '8150947767', 'uk', '64c61dda744b311b51c064ea7760a968', 'approved', '2025-06-29 15:07:00'),
(22, 'ram', 'ram store', 'ram@gmail.com', '7894561236', 'ram nivas', 'ed218e06b885297d0750b65be5e4041e', 'rejected', '2025-08-25 06:31:01'),
(23, 'just', 'just ', 'just@gmail.com', '7896541232', 'mlore', 'a727ad691c441d2c6cc5af5ba069d0f0', 'rejected', '2025-08-25 06:49:10'),
(24, 'Ganesh', 'Ganesh Store', 'ganesh@gmail.com', '1234567890', 'ganeshpura, 575001', 'e10adc3949ba59abbe56e057f20f883e', 'approved', '2025-09-07 09:13:54');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `email`, `message`, `rating`, `created_at`) VALUES
(1, 'kaushik', NULL, 'hiii', 4, '2025-05-20 10:41:34'),
(2, 'TEST2', NULL, 'THIS IS THE BEST WEBSITE EVER FO THE STOCK ORDER', 5, '2025-05-20 11:09:19'),
(3, 'root rooot', 'raj@gmail.com', 'another testing purpose', 1, '2025-05-20 11:13:22'),
(4, 'root rooot', 'aaaaa@gmail.com', 'qwe', 4, '2025-05-20 11:14:45'),
(5, 'kaushik kaushh', '12kaush12@gmail.com', 'asdfghjkl;', 5, '2025-05-20 11:15:11'),
(6, 'demo', 'demo@gmail.com', 'demo purpose the tesinominal displayed', 2, '2025-05-21 22:51:58'),
(7, 'tag', 'tag@gmail.com', 'very good', 4, '2025-05-29 10:07:42'),
(8, 'kaushik kaushh', 'a@com', 'd', 3, '2025-09-21 19:10:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_owner_id` (`shop_owner_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_owner_id` (`shop_owner_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `shop_owners`
--
ALTER TABLE `shop_owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=188;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=386;

--
-- AUTO_INCREMENT for table `shop_owners`
--
ALTER TABLE `shop_owners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`shop_owner_id`) REFERENCES `shop_owners` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`shop_owner_id`) REFERENCES `shop_owners` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
