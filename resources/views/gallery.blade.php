<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Blog - Gallery</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f8fb;
            color: #333;
        }

        nav {
            background: #087ea4;
            padding: 18px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            color: #087ea4;
        }

        .gallery {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 30px;
        }

        .photo {
            width: 220px;
            height: 150px;
            background: #d9eef5;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #087ea4;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav>
    <a href="/">Home</a>
    <a href="/destinations">Destinations</a>
    <a href="/gallery">Gallery</a>
    <a href="/contact">Contact</a>
</nav>

<div class="container">
    <h1>Travel Gallery</h1>

    <h2>Your Name</h2>
    <p><strong>Course:</strong> IPT 301</p>
    <p><strong>Section:</strong> Your Section</p>

    <p>
        A collection of memorable places, beautiful scenery,
        and travel experiences.
    </p>

    <div class="gallery">
        <div class="photo">Palawan</div>
        <div class="photo">Baguio</div>
        <div class="photo">Siargao</div>
        <div class="photo">Beach Trip</sdiv>
    </div>
</div>

</body>
</html>
