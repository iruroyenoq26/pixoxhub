<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixoxHub Fitness Club - Your Ultimate Fitness Destination</title>
    <meta name="description" content="PixoxHub Fitness Club offers comprehensive fitness programs, personal training, group classes, and wellness services. Join our community of fitness enthusiasts and achieve your health goals with expert guidance and state-of-the-art facilities.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .px7hub-main-container {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .nav8x-header-section {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav8x-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo9z-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .menu4k-navigation {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .menu4k-navigation a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .menu4k-navigation a:hover {
            color: #f39c12;
        }

        .hero2m-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/1552242/pexels-photo-1552242.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero2m-content {
            max-width: 800px;
            padding: 2rem;
        }

        .hero2m-title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero2m-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }

        .btn5w-primary {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn5w-primary:hover {
            background: #c0392b;
        }

        .about3n-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .container1x-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section7t-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .about3n-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about3n-text {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about3n-image {
            text-align: center;
        }

        .about3n-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .services6r-section {
            padding: 80px 0;
            background: white;
        }

        .services6r-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }

        .service8p-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .service8p-card:hover {
            transform: translateY(-5px);
        }

        .service8p-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #3498db;
        }

        .history4d-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .timeline9v-container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }

        .timeline9v-item {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .timeline9v-year {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f39c12;
            margin-bottom: 1rem;
        }

        .programs2k-section {
            padding: 80px 0;
            background: #2c3e50;
            color: white;
        }

        .programs2k-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .program5h-card {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
        }

        .program5h-card:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.05);
        }

        .trainers1j-section {
            padding: 80px 0;
            background: #ecf0f1;
        }

        .trainers1j-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }

        .trainer3s-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .trainer3s-card:hover {
            transform: translateY(-10px);
        }

        .trainer3s-image {
            height: 250px;
            background-size: cover;
            background-position: center;
        }

        .trainer3s-info {
            padding: 1.5rem;
        }

        .facilities8m-section {
            padding: 80px 0;
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
        }

        .facilities8m-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .facility7q-item {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }

        .reviews9x-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .reviews9x-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review4b-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .review4b-stars {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review4b-author {
            font-weight: bold;
            margin-top: 1rem;
            color: #2c3e50;
        }

        .contact6y-section {
            padding: 80px 0;
            background: #34495e;
            color: white;
        }

        .contact6y-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-top: 3rem;
        }

        .contact6y-info {
            font-size: 1.1rem;
        }

        .contact6y-item {
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact6y-icon {
            font-size: 1.5rem;
            color: #3498db;
        }

        .phone-link {
            color: white;
            text-decoration: none;
        }

        .phone-link:hover {
            color: #3498db;
        }

        .footer2z-section {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }

        .footer2z-links {
            margin-bottom: 1rem;
        }

        .footer2z-links a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            cursor: pointer;
        }

        .footer2z-links a:hover {
            color: #3498db;
        }

        .modal8k-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal8k-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            color: #333;
        }

        .modal8k-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .modal8k-close:hover {
            color: #333;
        }

        @media (max-width: 768px) {
            .menu4k-navigation {
                display: none;
            }
            
            .hero2m-title {
                font-size: 2.5rem;
            }
            
            .about3n-grid,
            .contact6y-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .section7t-title {
                font-size: 2rem;
            }
        }

        .nutrition5w-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .nutrition5w-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .nutrition5w-card {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .wellness3t-section {
            padding: 80px 0;
            background: #e8f5e8;
        }

        .wellness3t-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-top: 3rem;
        }

        .wellness3t-image {
            text-align: center;
        }

        .wellness3t-image img {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="px7hub-main-container">
    <!-- Navigation -->
    <header class="nav8x-header-section">
        <div class="nav8x-container">
            <a href="#home" class="logo9z-brand">PixoxHub Fitness</a>
            <nav>
                <ul class="menu4k-navigation">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#programs">Programs</a></li>
                    <li><a href="#trainers">Trainers</a></li>
                    <li><a href="#facilities">Facilities</a></li>
                    <li><a href="#nutrition">Nutrition</a></li>
                    <li><a href="#wellness">Wellness</a></li>
                    <li><a href="#history">History</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero2m-section">
        <div class="hero2m-content">
            <h1 class="hero2m-title">Transform Your Life</h1>
            <p class="hero2m-subtitle">Join PixoxHub Fitness Club and discover the best version of yourself through expert training, modern facilities, and a supportive community</p>
            <a href="#contact" class="btn5w-primary">Start Your Journey</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about3n-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">About PixoxHub Fitness</h2>
            <div class="about3n-grid">
                <div class="about3n-text">
                    <p>At PixoxHub Fitness Club, we believe that fitness is not just about physical transformation, but about creating a lifestyle that promotes overall well-being. Our state-of-the-art facility combines cutting-edge equipment with expert guidance to help you achieve your health and fitness goals.</p>
                    <p>Founded with the vision of making fitness accessible and enjoyable for everyone, we offer a comprehensive range of services including personal training, group fitness classes, nutritional counseling, and wellness programs. Our certified trainers are passionate about helping you succeed and will work with you to create a personalized fitness plan that fits your lifestyle and goals.</p>
                    <p>Whether you're a beginner taking your first steps into fitness or an experienced athlete looking to push your limits, PixoxHub Fitness Club provides the support, motivation, and resources you need to succeed.</p>
                </div>
                <div class="about3n-image">
                    <img src="https://images.pexels.com/photos/1954524/pexels-photo-1954524.jpeg" alt="Modern fitness facility">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services6r-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">Our Services</h2>
            <div class="services6r-grid">
                <div class="service8p-card">
                    <div class="service8p-icon">🏋️</div>
                    <h3>Personal Training</h3>
                    <p>One-on-one sessions with certified trainers who will create customized workout plans tailored to your specific goals and fitness level.</p>
                </div>
                <div class="service8p-card">
                    <div class="service8p-icon">👥</div>
                    <h3>Group Classes</h3>
                    <p>Join our energetic group fitness classes including yoga, pilates, HIIT, spinning, and dance fitness for a fun and motivating workout experience.</p>
                </div>
                <div class="service8p-card">
                    <div class="service8p-icon">🥗</div>
                    <h3>Nutrition Coaching</h3>
                    <p>Work with our nutrition experts to develop healthy eating habits and meal plans that complement your fitness routine and lifestyle.</p>
                </div>
                <div class="service8p-card">
                    <div class="service8p-icon">💪</div>
                    <h3>Strength Training</h3>
                    <p>Build muscle and increase strength with our comprehensive strength training programs using free weights, machines, and functional equipment.</p>
                </div>
                <div class="service8p-card">
                    <div class="service8p-icon">🏃</div>
                    <h3>Cardio Programs</h3>
                    <p>Improve cardiovascular health and endurance with our variety of cardio equipment and specialized cardio training programs.</p>
                </div>
                <div class="service8p-card">
                    <div class="service8p-icon">🧘</div>
                    <h3>Wellness Services</h3>
                    <p>Enhance your overall well-being with our wellness services including massage therapy, recovery sessions, and stress management programs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="programs2k-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">Fitness Programs</h2>
            <div class="programs2k-grid">
                <div class="program5h-card">
                    <h3>Beginner Bootcamp</h3>
                    <p>Perfect for fitness newcomers, this program introduces basic exercises and builds foundational strength and endurance.</p>
                </div>
                <div class="program5h-card">
                    <h3>Advanced Athletics</h3>
                    <p>High-intensity training for experienced fitness enthusiasts looking to push their limits and achieve peak performance.</p>
                </div>
                <div class="program5h-card">
                    <h3>Weight Management</h3>
                    <p>Comprehensive program combining exercise and nutrition guidance for healthy and sustainable weight management.</p>
                </div>
                <div class="program5h-card">
                    <h3>Senior Fitness</h3>
                    <p>Specially designed low-impact exercises for older adults focusing on mobility, balance, and maintaining independence.</p>
                </div>
                <div class="program5h-card">
                    <h3>Youth Training</h3>
                    <p>Fun and engaging fitness programs for teenagers that promote healthy habits and athletic development.</p>
                </div>
                <div class="program5h-card">
                    <h3>Rehabilitation Support</h3>
                    <p>Gentle exercise programs designed to support recovery and rehabilitation under professional guidance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Trainers Section -->
    <section id="trainers" class="trainers1j-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">Meet Our Expert Trainers</h2>
            <div class="trainers1j-grid">
                <div class="trainer3s-card">
                    <div class="trainer3s-image" style="background-image: url('https://images.pexels.com/photos/1431282/pexels-photo-1431282.jpeg');"></div>
                    <div class="trainer3s-info">
                        <h3>Sarah Johnson</h3>
                        <p><strong>Certified Personal Trainer & Nutrition Specialist</strong></p>
                        <p>With over 8 years of experience, Sarah specializes in strength training and weight management. She holds certifications from NASM and ACSM.</p>
                    </div>
                </div>
                <div class="trainer3s-card">
                    <div class="trainer3s-image" style="background-image: url('https://images.pexels.com/photos/1431283/pexels-photo-1431283.jpeg');"></div>
                    <div class="trainer3s-info">
                        <h3>Mike Rodriguez</h3>
                        <p><strong>HIIT & Functional Training Expert</strong></p>
                        <p>Mike brings 6 years of experience in high-intensity training and functional fitness. He's passionate about helping clients achieve their athletic goals.</p>
                    </div>
                </div>
                <div class="trainer3s-card">
                    <div class="trainer3s-image" style="background-image: url('https://images.pexels.com/photos/1431284/pexels-photo-1431284.jpeg');"></div>
                    <div class="trainer3s-info">
                        <h3>Emma Chen</h3>
                        <p><strong>Yoga & Pilates Instructor</strong></p>
                        <p>Emma is a certified yoga and pilates instructor with 5 years of experience in mind-body fitness and flexibility training.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="facilities8m-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">World-Class Facilities</h2>
            <div class="facilities8m-grid">
                <div class="facility7q-item">
                    <h3>🏋️ Strength Training Zone</h3>
                    <p>Fully equipped with the latest strength training equipment including free weights, cable machines, and functional training tools.</p>
                </div>
                <div class="facility7q-item">
                    <h3>🏃 Cardio Theater</h3>
                    <p>State-of-the-art cardio equipment with individual entertainment systems and climate control for optimal workout conditions.</p>
                </div>
                <div class="facility7q-item">
                    <h3>🧘 Mind-Body Studio</h3>
                    <p>Peaceful studio space dedicated to yoga, pilates, meditation, and other mind-body wellness activities.</p>
                </div>
                <div class="facility7q-item">
                    <h3>🏊 Aquatic Center</h3>
                    <p>Olympic-size swimming pool with lanes for lap swimming, water aerobics, and aquatic therapy programs.</p>
                </div>
                <div class="facility7q-item">
                    <h3>🥤 Juice Bar</h3>
                    <p>Healthy refreshment station offering fresh smoothies, protein shakes, and nutritious snacks to fuel your workouts.</p>
                </div>
                <div class="facility7q-item">
                    <h3>🚿 Locker Rooms</h3>
                    <p>Spacious and clean locker rooms with showers, saunas, and all the amenities you need for a complete fitness experience.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nutrition Section -->
    <section id="nutrition" class="nutrition5w-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">Nutrition & Wellness</h2>
            <div class="nutrition5w-grid">
                <div class="nutrition5w-card">
                    <h3>🥗 Meal Planning</h3>
                    <p>Personalized meal plans designed to support your fitness goals and dietary preferences, created by certified nutritionists.</p>
                </div>
                <div class="nutrition5w-card">
                    <h3>📊 Body Composition Analysis</h3>
                    <p>Advanced body composition testing to track your progress and adjust your nutrition and training plans accordingly.</p>
                </div>
                <div class="nutrition5w-card">
                    <h3>🍎 Nutrition Education</h3>
                    <p>Learn about healthy eating habits, portion control, and how to make nutritious choices that fit your lifestyle.</p>
                </div>
                <div class="nutrition5w-card">
                    <h3>💊 Supplement Guidance</h3>
                    <p>Expert advice on safe and effective supplements to enhance your fitness results and overall health.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Wellness Section -->
    <section id="wellness" class="wellness3t-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">Complete Wellness Experience</h2>
            <div class="wellness3t-content">
                <div>
                    <h3>Recovery & Regeneration</h3>
                    <p>Our wellness center offers comprehensive recovery services including massage therapy, stretching sessions, and recovery protocols to help your body heal and perform at its best.</p>
                    <h3>Stress Management</h3>
                    <p>Learn effective stress management techniques through our mindfulness programs, meditation classes, and relaxation workshops designed to improve your mental well-being.</p>
                    <h3>Sleep Optimization</h3>
                    <p>Discover the importance of quality sleep for fitness and health through our sleep education programs and personalized sleep improvement strategies.</p>
                </div>
                <div class="wellness3t-image">
                    <img src="https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg" alt="Wellness and recovery area">
                </div>
            </div>
        </div>
    </section>

    <!-- History Section -->
    <section id="history" class="history4d-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">Our Journey</h2>
            <div class="timeline9v-container">
                <div class="timeline9v-item">
                    <div class="timeline9v-year">2018</div>
                    <h3>The Beginning</h3>
                    <p>PixoxHub Fitness Club was founded with a simple mission: to create a welcoming space where people of all fitness levels could pursue their health goals. We started with a small facility and a team of three dedicated trainers.</p>
                </div>
                <div class="timeline9v-item">
                    <div class="timeline9v-year">2019</div>
                    <h3>Expansion & Growth</h3>
                    <p>Due to overwhelming community support, we expanded our facility to include a dedicated group fitness studio and added specialized equipment for functional training and rehabilitation.</p>
                </div>
                <div class="timeline9v-item">
                    <div class="timeline9v-year">2020</div>
                    <h3>Innovation During Challenges</h3>
                    <p>When the world faced unprecedented challenges, we adapted by launching virtual training programs and outdoor fitness classes, ensuring our members could maintain their fitness routines safely.</p>
                </div>
                <div class="timeline9v-item">
                    <div class="timeline9v-year">2021</div>
                    <h3>Wellness Integration</h3>
                    <p>We expanded our services to include comprehensive wellness programs, adding nutrition counseling, mental health support, and recovery services to address total well-being.</p>
                </div>
                <div class="timeline9v-item">
                    <div class="timeline9v-year">2022</div>
                    <h3>Community Impact</h3>
                    <p>Launched community outreach programs including free fitness classes for seniors, youth sports training, and partnerships with local schools to promote healthy lifestyles.</p>
                </div>
                <div class="timeline9v-item">
                    <div class="timeline9v-year">2023</div>
                    <h3>Technology Integration</h3>
                    <p>Introduced cutting-edge fitness technology including wearable device integration, AI-powered workout recommendations, and virtual reality fitness experiences.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="reviews9x-section">
        <div class="container1x-wrapper">
            <h2 class="section7t-title">What Our Members Say</h2>
            <div class="reviews9x-grid">
                <div class="review4b-card">
                    <div class="review4b-stars">⭐⭐⭐⭐⭐</div>
                    <p>"PixoxHub Fitness has completely transformed my approach to health and fitness. The trainers are incredibly knowledgeable and supportive, and the facility is always clean and well-maintained. I've achieved goals I never thought possible!"</p>
                    <div class="review4b-author">- Jennifer Martinez, Member since 2019</div>
                </div>
                <div class="review4b-card">
                    <div class="review4b-stars">⭐⭐⭐⭐⭐</div>
                    <p>"The group classes here are amazing! The instructors create such a positive and motivating environment. I've made great friends and have never been in better shape. The variety of classes keeps things interesting and challenging."</p>
                    <div class="review4b-author">- David Thompson, Member since 2020</div>
                </div>
                <div class="review4b-card">
                    <div class="review4b-stars">⭐⭐⭐⭐⭐</div>
                    <p>"As someone who was intimidated by gyms, PixoxHub made me feel welcome from day one. The staff took time to show me around and help me create a workout plan. Now I look forward to coming here every day!"</p>
                    <div class="review4b-author">- Lisa Chen, Member since 2021</div>
                </div>
                <div class="review4b-card">
                    <div class="review4b-stars">⭐⭐⭐⭐⭐</div>
<p>"The nutrition coaching program here changed my life. I learned how to fuel my body properly and the results have been incredible. Combined with the excellent training programs, I've never felt healthier or more energetic."</p>
<div class="review4b-author">- Robert Kim, Member since 2020</div>
</div>
<div class="review4b-card">
<div class="review4b-stars">⭐⭐⭐⭐⭐</div>
<p>"The personal trainers at PixoxHub are exceptional. They really listen to your goals and create programs that work for your lifestyle. I've been training here for two years and continue to see improvements in my strength and overall fitness."</p>
<div class="review4b-author">- Amanda Foster, Member since 2021</div>
</div>
<div class="review4b-card">
<div class="review4b-stars">⭐⭐⭐⭐⭐</div>
<p>"What sets PixoxHub apart is their focus on overall wellness, not just physical fitness. The stress management workshops and recovery services have helped me achieve better work-life balance and improved sleep quality."</p>
<div class="review4b-author">- Michael Rodriguez, Member since 2022</div>
</div>
</div>
</div>
</section>
<!-- Contact Section -->
<section id="contact" class="contact6y-section">
    <div class="container1x-wrapper">
        <h2 class="section7t-title">Get In Touch</h2>
        <div class="contact6y-grid">
            <div class="contact6y-info">
                <h3>Visit Our Facility</h3>
                <p>We'd love to show you around our state-of-the-art facility and help you get started on your fitness journey. Stop by for a tour or contact us to schedule a consultation with one of our fitness experts.</p>
                
                <div class="contact6y-item">
                    <span class="contact6y-icon">📍</span>
                    <div>
                        <strong>Address:</strong><br>
                        2847 Fitness Boulevard<br>
                        Wellness District, CA 90210
                    </div>
                </div>
                
                <div class="contact6y-item">
                    <span class="contact6y-icon">📞</span>
                    <div>
                        <strong>Phone:</strong><br>
                        <a href="tel:+15551234567" class="phone-link">(555) 123-4567</a>
                    </div>
                </div>
                
                <div class="contact6y-item">
                    <span class="contact6y-icon">✉️</span>
                    <div>
                        <strong>Email:</strong><br>
                        info@pixoxhubfitness.com
                    </div>
                </div>
                
                <div class="contact6y-item">
                    <span class="contact6y-icon">🕒</span>
                    <div>
                        <strong>Hours:</strong><br>
                        Monday - Friday: 5:00 AM - 11:00 PM<br>
                        Saturday - Sunday: 6:00 AM - 10:00 PM
                    </div>
                </div>
            </div>
            
            <div class="contact6y-info">
                <h3>Why Choose PixoxHub Fitness?</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 1rem;">✅ Certified and experienced trainers</li>
                    <li style="margin-bottom: 1rem;">✅ State-of-the-art equipment and facilities</li>
                    <li style="margin-bottom: 1rem;">✅ Flexible membership options</li>
                    <li style="margin-bottom: 1rem;">✅ Comprehensive wellness programs</li>
                    <li style="margin-bottom: 1rem;">✅ Supportive community environment</li>
                    <li style="margin-bottom: 1rem;">✅ Convenient location and hours</li>
                    <li style="margin-bottom: 1rem;">✅ Clean and safe facility</li>
                    <li style="margin-bottom: 1rem;">✅ Personalized fitness solutions</li>
                </ul>
                
                <h3 style="margin-top: 2rem;">Ready to Start?</h3>
                <p>Take the first step towards a healthier, stronger you. Contact us today to schedule your complimentary consultation and facility tour. Our team is ready to help you achieve your fitness goals!</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer2z-section">
    <div class="container1x-wrapper">
        <div class="footer2z-links">
            <a onclick="showPrivacyPolicy()">Privacy Policy</a>
            <a onclick="showTermsOfService()">Terms of Service</a>
            <a href="#contact">Contact Us</a>
            <a href="#about">About</a>
        </div>
        <p>© 2023 PixoxHub Fitness Club. All rights reserved. | Transforming lives through fitness and wellness.</p>
    </div>
</footer>

<!-- Privacy Policy Modal -->
<div id="privacyModal" class="modal8k-overlay">
    <div class="modal8k-content">
        <span class="modal8k-close" onclick="closeModal('privacyModal')">×</span>
        <h2>Privacy Policy</h2>
        <p><strong>Effective Date:</strong> January 1, 2023</p>
        
        <h3>1. Information We Collect</h3>
        <p>PixoxHub Fitness Club collects information you provide directly to us, such as when you create an account, sign up for membership, participate in our programs, or contact us for support.</p>
        
        <h3>2. How We Use Your Information</h3>
        <p>We use the information we collect to provide, maintain, and improve our services, process transactions, send you technical notices and support messages, and communicate with you about products, services, and events.</p>
        
        <h3>3. Information Sharing</h3>
        <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy or as required by law.</p>
        
        <h3>4. Data Security</h3>
        <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
        
        <h3>5. Your Rights</h3>
        <p>You have the right to access, update, or delete your personal information. You may also opt out of certain communications from us.</p>
        
        <h3>6. Cookies and Tracking</h3>
        <p>We use cookies and similar tracking technologies to enhance your experience on our website and analyze usage patterns.</p>
        
        <h3>7. Contact Information</h3>
        <p>If you have any questions about this Privacy Policy, please contact us at privacy@pixoxhubfitness.com or call (555) 123-4567.</p>
    </div>
</div>

<!-- Terms of Service Modal -->
<div id="termsModal" class="modal8k-overlay">
    <div class="modal8k-content">
        <span class="modal8k-close" onclick="closeModal('termsModal')">×</span>
        <h2>Terms of Service</h2>
        <p><strong>Effective Date:</strong> January 1, 2023</p>
        
        <h3>1. Acceptance of Terms</h3>
        <p>By accessing and using PixoxHub Fitness Club services, you accept and agree to be bound by the terms and provision of this agreement.</p>
        
        <h3>2. Membership Terms</h3>
        <p>Membership fees are due monthly in advance. Members must follow all facility rules and guidelines. We reserve the right to terminate memberships for violations of our policies.</p>
        
        <h3>3. Facility Use</h3>
        <p>Members must use equipment properly and safely. PixoxHub Fitness Club is not responsible for injuries that occur due to improper use of equipment or failure to follow safety guidelines.</p>
        
        <h3>4. Health and Safety</h3>
        <p>Members participate in fitness activities at their own risk. We recommend consulting with a healthcare provider before beginning any exercise program.</p>
        
        <h3>5. Cancellation Policy</h3>
        <p>Membership cancellations must be submitted in writing 30 days in advance. Certain membership types may have different cancellation terms.</p>
        
        <h3>6. Code of Conduct</h3>
        <p>Members must treat staff and other members with respect. Inappropriate behavior, including harassment or discrimination, will result in immediate membership termination.</p>
        
        <h3>7. Limitation of Liability</h3>
        <p>PixoxHub Fitness Club's liability is limited to the extent permitted by law. We are not liable for indirect, incidental, or consequential damages.</p>
        
        <h3>8. Changes to Terms</h3>
        <p>We reserve the right to modify these terms at any time. Members will be notified of significant changes via email or posted notices.</p>
        
        <h3>9. Contact Information</h3>
        <p>For questions about these Terms of Service, contact us at legal@pixoxhubfitness.com or call (555) 123-4567.</p>
    </div>
</div>

<script>
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Modal functions
    function showPrivacyPolicy() {
        document.getElementById('privacyModal').style.display = 'block';
    }

    function showTermsOfService() {
        document.getElementById('termsModal').style.display = 'block';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const privacyModal = document.getElementById('privacyModal');
        const termsModal = document.getElementById('termsModal');
        
        if (event.target === privacyModal) {
            privacyModal.style.display = 'none';
        }
        if (event.target === termsModal) {
            termsModal.style.display = 'none';
        }
    }

    // Add scroll effect to navigation
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.nav8x-header-section');
        if (window.scrollY > 100) {
            header.style.background = 'rgba(44, 62, 80, 0.95)';
            header.style.backdropFilter = 'blur(10px)';
        } else {
            header.style.background = 'linear-gradient(135deg, #2c3e50, #3498db)';
            header.style.backdropFilter = 'none';
        }
    });

    // Add animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all sections for animation
    document.querySelectorAll('section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });

    // Add loading animation
    window.addEventListener('load', function() {
        document.body.style.opacity = '1';
        document.body.style.transition = 'opacity 0.5s ease';
    });

    // Initialize page
    document.body.style.opacity = '0';
</script>
</body>
</html>
