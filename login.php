<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Gallery</title>
    <style>
        body {
            background: linear-gradient(120deg, #f0f4f8 60%, #e0e7ef 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .furniture-container {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.13);
            padding: 50px 60px 40px 60px;
            position: relative;
            overflow: hidden;
        }
        .hype {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(90deg, #ffb347 0%, #ffcc33 100%);
            color: #222;
            font-size: 1.5em;
            font-weight: bold;
            text-align: center;
            padding: 18px 0 12px 0;
            letter-spacing: 2px;
            box-shadow: 0 2px 12px rgba(255, 204, 51, 0.15);
            animation: hypeGlow 2s infinite alternate;
        }
        @keyframes hypeGlow {
            from { box-shadow: 0 2px 12px rgba(255, 204, 51, 0.15); }
            to { box-shadow: 0 4px 32px 8px #ffe066; }
        }
        h1 {
            color: #2d3e50;
            text-align: center;
            margin-bottom: 36px;
            margin-top: 60px;
        }
        .furniture-list {
            display: flex;
            flex-wrap: wrap;
            gap: 36px;
            justify-content: center;
        }
        .item {
            background: #f9fafb;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            padding: 28px 18px 18px 18px;
            width: 230px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        .item:hover {
            transform: translateY(-8px) scale(1.04);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        .item img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 16px;
        }
        .item h2 {
            font-size: 1.22em;
            margin: 12px 0 7px 0;
            color: #1a2b3c;
        }
        .item p {
            color: #555;
            font-size: 1em;
            margin-bottom: 0;
        }
        .badge {
            position: absolute;
            top: 18px;
            right: 18px;
            background: #ffb347;
            color: #fff;
            font-size: 0.85em;
            font-weight: bold;
            padding: 4px 12px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(255,179,71,0.13);
        }
    </style>
</head>
<body>
    <div class="furniture-container">
        <div class="hype">🔥 Mega Furniture Sale! Modern Comfort, Timeless Style. Shop Now &amp; Transform Your Home! 🔥</div>
        <h1>Furniture Gallery</h1>
        <div class="furniture-list">
            <div class="item">
                <span class="badge">Best Seller</span>
                <img src="https://cdn-icons-png.flaticon.com/512/1532/1532801.png" alt="Chair">
                <h2>Chair</h2>
                <p>Comfortable wooden chair for your living room.</p>
            </div>
            <div class="item">
                <img src="https://cdn-icons-png.flaticon.com/512/1532/1532797.png" alt="Table">
                <h2>Table</h2>
                <p>Modern dining table, perfect for family meals.</p>
            </div>
            <div class="item">
                <span class="badge">New Arrival</span>
                <img src="https://cdn-icons-png.flaticon.com/512/1532/1532812.png" alt="Sofa">
                <h2>Sofa</h2>
                <p>Soft and stylish sofa for your lounge area.</p>
            </div>
            <div class="item">
                <img src="https://cdn-icons-png.flaticon.com/512/1532/1532807.png" alt="Bed">
                <h2>Bed</h2>
                <p>Queen size bed with a comfortable mattress.</p>
            </div>
            <div class="item">
                <img src="https://cdn-icons-png.flaticon.com/512/1532/1532805.png" alt="Wardrobe">
                <h2>Wardrobe</h2>
                <p>Spacious wardrobe for all your clothes and accessories.</p>
            </div>
            <div class="item">
                <span class="badge">Trending</span>
                <img src="https://cdn-icons-png.flaticon.com/512/1532/1532803.png" alt="Bookshelf">
                <h2>Bookshelf</h2>
                <p>Elegant bookshelf to organize your favorite books.</p>
            </div>
        </div>
    </div>
</body>
</html>
