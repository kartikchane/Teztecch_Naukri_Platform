<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Teztecch Naukri</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* General Body Styles */
        body {
            font-family: 'Open Sans', sans-serif; /* Clean, readable body font */
            margin: 0;
            padding: 0;
            background-color: #f9fbfd; /* Very light background for professionalism */
            color: #333; /* Standard dark text color */
            line-height: 1.5;
        }

        /* Container for content centering and width control */
        .container {
            max-width: 1000px; /* Optimal reading width */
            margin: 0 auto; /* Center the container */
            padding: 20px 20px; /* Padding on sides for smaller screens */
        }

        /* Section Styling */
        .about-us-section {
            background-color: #ffffff; /* White background for the main content block */
            padding: 0px 0; /* Vertical padding for the section */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); /* Subtle shadow for depth */
            border-radius: 10px; /* Slightly rounded corners */
            margin-top: 0px; /* Space from top of page */
            margin-bottom: 1px; /* Space from bottom of page */
        }

        /* Headings */
        .main-heading {
            font-family: 'Montserrat', sans-serif; /* Stronger font for main titles */
            font-size: 2rem; /* Large and impactful */
            font-weight: 700;
            color: #2c3e50; /* Darker, professional blue-grey */
            text-align: center;
            margin-bottom: 10px;
            margin-top: 10px;
        }

        .sub-heading {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem; /* Prominent subtitle */
            font-weight: 600;
            color: #19c6b7; /* A vibrant blue as an accent */
            text-align: center;
            margin-bottom: 30px;
            position: relative; /* For the underline effect */
            padding-bottom: 15px;
        }

        .sub-heading::after {
            content: '';
            display: block;
            width: 80px; /* Short underline */
            height: 4px;
            background-color: #19c6b7; /* A complementary green accent */
            margin: 15px auto 0; /* Center the underline */
            border-radius: 2px;
        }

        /* Paragraphs */
        p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
        }

        p.intro {
            font-size: 1rem;
            font-weight: 400;
            text-align: center;
            max-width: 700px; /* Control line length for readability */
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 40px;
        }

        /* Mission and Beliefs List */
        .beliefs-list {
            list-style: none; /* Remove default bullets */
            padding: 0;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap; /* Allow wrapping on smaller screens */
            margin-top: 40px;
            margin-bottom: 40px;
            gap: 20px; /* Space between list items */
        }

        .beliefs-list li {
            background-color: #ffffff; /* White background */
            border: 2px solid #19c6b7; /* Border with #19c6b7 */
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: 600;
            color: #333; /* Dark text */
            font-size: 1rem;
            text-align: center;
            flex: 1 1 calc(33% - 40px);
            min-width: 180px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            transition: background-color 0.3s ease, 
                        color 0.3s ease, 
                        border-color 0.3s ease, 
                        transform 0.3s ease, 
                        box-shadow 0.3s ease;
        }

        .beliefs-list li:hover {
            background-color: #19c6b7; /* Fill color on hover */
            border-color: #19c6b7;     /* Smooth transition */
            color: #fff; /* White text */
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }


        /* Key Highlights (Job Seekers / Employers) */
        .highlight-section {
            display: flex;
            gap: 30px;
            margin-top: 40px;
            margin-bottom: 40px;
            flex-wrap: wrap; /* Allow wrapping on smaller screens */
            justify-content: center; /* Center items when they wrap */
        }

        .highlight-card {
            background-color: #fdfdfd; /* Off-white for highlight cards */
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 30px;
            flex: 1 1 calc(50% - 30px); /* Two columns, with gap consideration */
            min-width: 300px; /* Minimum width before stacking */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .highlight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .highlight-card h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            color: #ffcc00; /* Accent color for titles */
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .highlight-card h3 span.icon {
            font-size: 1.2rem; /* Size of the emoji icon */
            margin-right: 10px;
        }

        .highlight-card p {
            font-size: 1rem;
            color: #666;
            margin-bottom: 0;
        }

        /* Concluding Call to Action */
        p.call-to-action {
            font-size: 1.2rem;
            font-weight: 600;
            text-align: center;
            color: #2c3e50;
            margin-top: 50px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .main-heading {
                font-size: 2.2rem;
            }
            .sub-heading {
                font-size: 1.5rem;
            }
            .beliefs-list li {
                flex: 1 1 calc(50% - 20px); /* 2 items per row on medium screens */
            }
            .highlight-card {
                flex: 1 1 100%; /* Stack cards on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .main-heading {
                font-size: 1.8rem;
            }
            .sub-heading {
                font-size: 1.2rem;
            }
            .beliefs-list li {
                flex: 1 1 100%; /* 1 item per row on very small screens */
            }
            .container {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>

    <section class="about-us-section">
        <div class="container">
            <h1 class="main-heading">About Us</h1>
            <h2 class="sub-heading">Teztecch Naukri— Bridging Talent with Opportunity</h2>

            <p class="intro">
                At Teztecch Naukri, we’re on a mission to simplify the job hunt and hiring process in India. Whether you're a fresher, an experienced professional, or a business looking for great talent — our platform connects the right people at the right time.
            </p>

            <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.6rem; color: #333; text-align: center; margin-top: 40px; margin-bottom: 30px;">We believe in:</h3>
            <ul class="beliefs-list">
                <li>Transparency</li>
                <li>Speed</li>
                <li>Innovation</li>
                <li>Empowering Careers & Companies</li>
            </ul>

            <p>
                Our smart search engine, verified profiles, and AI-driven match system ensure that both job seekers and recruiters save time and find the perfect fit.
            </p>

            <div class="highlight-section">
                <div class="highlight-card">
                    <h3><span class="icon">🧑‍💻</span> For Job Seekers:</h3>
                    <p>Create your profile, upload your resume, and apply for verified jobs easily.</p>
                </div>
                <div class="highlight-card">
                    <h3><span class="icon">🏢</span> For Employers:</h3>
                    <p>Post job openings, filter talent, and manage applicants all in one place.</p>
                </div>
            </div>

            <p class="call-to-action">
                Together, let’s shape a better workforce.<br>
                Let’s grow. Let’s hire. Let’s get hired.
            </p>
        </div>
    </section>

</body>
</html>