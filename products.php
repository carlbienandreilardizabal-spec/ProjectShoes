<?php
session_start();
include 'dbconnect.php';

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nike - Just Do It</title>
    <link rel="stylesheet" href="styleA.css">
    <script src="//code.tidio.co/mxp5qmaep4p91llqzjv5avmsoxuwwrl6.js" async></script>
    <link rel="shortcut icon" href="image/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<style>
 .main_image {
      opacity: 0;
      transform: translateX(-100px); /* start from left */
      transition: all 0.8s ease-out;
      max-width: 400px;
      margin: 100px auto;
      text-align: center;
    }
.main_image.show {
      opacity: 1;
      transform: translateX(0);
    }

.star-rating i {
  font-size: 20px;
  color: gold;
  cursor: pointer;
  margin: 2px;
  transition: transform 0.2s;
}
.star-rating i:hover {
  transform: scale(1.2);
}

</style>

<body>

    <section>
        <nav id="links">
    <div class="logo">
        <h4>Shoe <span>MeRoyalty</span></h4>
    </div>

    <div class="hamburger" id="hamburger">
        <i class="fa fa-bars"></i>
    </div>

    <ul id="nav-list"> 
        <li><a href="#Home">Home</a></li>
        <li><a href="#Products">Products</a></li>
        <li><a href="#About">About</a></li>
        <li><a href="#Services">Services</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
        <li class="profile-menu">
        <div id="profileIcon">
        <i class="fa-solid fa-user-circle fa-lg"></i>
        </div>
        <div id="profileCard" class="profile-card hidden">
        <p><strong>Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>!</strong></p>
        <a id="openOrdersBtn">Order status</a>
        <div id="ordersModal" class="modal" style="display:none;">
          <div class="modal-content">
            <span id="closeModal" style="cursor:pointer;">&times;</span>
            <h2>Your Orders</h2>
            <div id="ordersContent">
              <!-- Orders will load here -->
              Loading...
            </div>
          </div>
        </div>
        <a href="logout.php">Logout</a>
        </div>
        </li>
        <?php else: ?>
        <li><a href="login.html">Login</a></li>
        <?php endif; ?>


        <li><a href="addtocart.html">
            <div class="cart-icon">
                
                <span id="cart-count">0</span>
            
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
        </a></li>
    </ul>
</nav>

        <div class="main" id="Home">
            <div class="main_content">
                <div class="main_text">
                    <h1>NIKE<br><span>Collection</span></h1>
                    <p> Unleash Your Potential with Nike Shoes Gear up for success with Nike, where every step fuels your ambition. Crafted with precision and passion, Nike shoes combine cutting-edge technology, supreme comfort, and sleek designs to help you excel in every stride. Whether you're chasing fitness goals, breaking records, or making bold fashion statements, Nike has you covered. Feel the difference with advanced cushioning, unrivaled durability, and styles that turn heads. Nike isn't just a brand—it's a movement. Step up, stand out, and *Just Do It*. Discover your perfect pair today and redefine what's possible!
                    </p>
                </div>
                <div class="main_image">
                    <img src="image/shoes.png">
                </div>
            </div>
        </div>
<script>
    // Observe when .main_image enters viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
        }
      });
    });

    const imageDiv = document.querySelector('.main_image');
    observer.observe(imageDiv);


  </script>
    </section>


    <!--Products-->
<div class="products" id="Products">
    <h1>Products</h1>
    <div class="box">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share shareBtn"></i>
                </div>

                <div class="image">
                    <img src="image/<?= htmlspecialchars($row['image']) ?>?v=<?= time(); ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                </div>

                <div class="products_text">
                    <h2><?= htmlspecialchars($row['brand']) ?></h2>
                    <p><?= htmlspecialchars($row['name']) ?></p>
                    <h3>₱<?= number_format($row['price'], 2) ?></h3>
                    <?php
                    $sizes = array_map('trim', explode(',', $row['sizes']));
                        ?>
                        <label for="size-<?= $row['id'] ?>">Size:</label>
                        <select id="size-<?= $row['id'] ?>" class="product-size">
                            <?php foreach ($sizes as $size): ?>
                                <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                            <?php endforeach; ?>
                        </select>
                    
                    <div class="products_star">
                    <?php 
                        if (is_null($row['review_stars']) || $row['review_count'] == 0) {
                         echo "<small>No reviews yet</small>";
                        } else {
                             $rating = round($row['review_stars']); 
                                  for ($i = 0; $i < 5; $i++): 
                                     echo $i < $rating 
                                    ? '<i class="fa-solid fa-star"></i>' 
                                    : '<i class="fa-regular fa-star"></i>';
                                    endfor;
                        echo " <small>(" . $row['review_count'] . " reviews)</small>";
                        }
                    ?>
    </div>
            <form action="submit_review.php" method="POST" style="margin-top: 10px;">
                 <div class="star-rating" data-product-id="<?= $row['id'] ?>">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-regular fa-star" data-value="<?= $i ?>"></i>
                    <?php endfor; ?>
                 </div>
                 <div class="rating-message"></div>
             </form>

                        
                    <?php if ($row['stock'] <= 0): ?>
                        <span class="out-of-stock">Out of Stock</span>
                        <button class="btn add-to-cart" data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['name']) ?>" data-price="₱<?= number_format($row['price'], 2) ?>" data-img="image/<?= htmlspecialchars($row['image']) ?>">Pre-order</button>
                    <?php else: ?>
                        <button class="btn add-to-cart" data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['name']) ?>" data-price="₱<?= number_format($row['price'], 2) ?>" data-img="image/<?= htmlspecialchars($row['image']) ?>">Add To Cart</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

 <!--Products-->



    <!--About-->

    <div class="about" id="About">
        
        <h1>Web<span>About</span></h1>

        <div class="about_main">
            <div class="about_image">
                <div class="about_small_image">
                    <img src="image/red_shoes1.png" onclick="functio(this)">
                    <img src="image/red_shoes2.png" onclick="functio(this)">
                    <img src="image/red_shoes3.png" onclick="functio(this)">
                    <img src="image/red_shoes4.png" onclick="functio(this)">
                </div>

                <div class="image_contaner">
                    <img src="image/red_shoes1.png" id="imagebox">
                </div>

            </div>

            <div class="about_text">
                <p>
                    Elevate Your Game with Nike Shoes

Step into a world of innovation, style, and unmatched performance with Nike Shoes. Designed for athletes, trendsetters, and everyday heroes, Nike blends cutting-edge technology with timeless designs to redefine comfort and support. Whether you're hitting the track, the court, or the streets, Nike ensures every step feels like a leap forward.  

From iconic Air Max cushioning to Flyknit precision, experience footwear that pushes boundaries and inspires greatness. Don't just walk — soar with Nike, the brand trusted by champions around the globe.  

Explore the collection and discover the perfect pair to fuel your passion and style. Nike: Just Do It.
                </p>
            </div>

        </div>

        <a href="#Products" class="about_btn">Shop Now</a>

        
        <script>
    const images = [
        "image/red_shoes1.png",
        "image/red_shoes2.png",
        "image/red_shoes3.png",
        "image/red_shoes4.png"
    ];

    let currentIndex = 0;
    const imageBox = document.getElementById("imagebox");

    function showSlide(index) {
        currentIndex = index;
        if (currentIndex < 0) {
            currentIndex = images.length - 1;
        } else if (currentIndex >= images.length) {
            currentIndex = 0;
        }
        imageBox.src = images[currentIndex];
    }

    function nextSlide() {
        showSlide(currentIndex + 1);
    }


    setInterval(nextSlide, 3000);

    
    function functio(small) {
        let index = images.indexOf(small.src);
        if (index !== -1) {
            showSlide(index);
        }
    }

    
    showSlide(0);

</script>
        
    </div>


    <!--Services-->

    <div class="services" id="Services">
        <h1>our<span>services</span></h1>

        <div class="services_cards">
            <div class="services_box">
                <i class="fa-solid fa-truck-fast"></i>
                <h3>Fast Delivery</h3>
                <p>
                    Order now and experience the convenience of fast delivery. Your next step is just a click away!
                </p>
            </div>

            <div class="services_box">
                <i class="fa-solid fa-rotate-left"></i>
                <h3>10 Days Replacement</h3>
                <p>
                    At NIke, we believe in delivering both quality and peace of mind. That’s why we offer a 10-Day Replacement Guarantee on all our shoes!
                </p>
            </div>

            <div class="services_box">
                <i class="fa-solid fa-headset"></i>
                <h3>24 x 7 Support</h3>
                <p>
                    Try them today and feel the difference 24/7!
                </p>
            </div>
        </div>

    </div>
    <!--Footer-->

    <footer>
        <div class="footer_main">
            <div class="tag">
                <h1>Contact</h1>
                <a href="#"><i class="fa-solid fa-house"></i>San Roque San rafael, Bulacan. </a>
                <a href="#"><i class="fa-solid fa-phone"></i>+63 9272588963</a>
                <a href="mailto:acostapaolo864@gmail.com"><i class="fa-solid fa-envelope"></i>acostapaolo864@gmail.com</a>
            </div>

            <div class="tag">
                <h1>Get Help</h1>
                <a href="#" class="center">FAQ</a>
                <a href="#" class="center">Shipping</a>
                <a href="#" class="center">Returns</a>
                <a href="#" class="center">Payment Options</a>
            </div>

            <div class="tag">
                <h1>Our Stores</h1>
                <a href="#" class="center">San Rafael, Bulacan</a>
                <a href="#" class="center">Sta Cruz, Ilocos Sur</a>
                <a href="#" class="center">Baliwag, Bulacan</a>
                <a href="#" class="center">Tagudin, Ilocos Sur</a>
            </div>

            <div class="tag">
                <h1>Follow Us</h1>
                <div class="social_link">
                    <a href="https://www.facebook.com/paolo.villangca.9"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://l.facebook.com/l.php?u=https%3A%2F%2Fwww.instagram.com%2F_paopaww%2Fprofilecard%2F%3Figsh%3DaG42Y3FrczRhamE3%26fbclid%3DIwZXh0bgNhZW0CMTAAAR1UWbwocIC08f_YtahcoiQ20EKOuM-FqH9YoZvtgPj4LIU1wNSov69ovgQ_aem_0g3R22EL53jDYxRBCgwGNA&h=AT2eQlz-Nsw5Jr5WWHmKADZILKaeUIkehcscle16EsFf9IRtxUfVGvH9JD9MKVHMO6_xhefxsECbwQHbIGxIXhCteaUQxaHOFsE6e-jMz5gAbmmmNtVn1BgQZpP6Xs2XpSD3"><i class="fa-brands fa-instagram"></i></a>                                       
                </div>
            </div>
            </div>

        </div>
    </footer>

<script>
    const hamburger = document.getElementById('hamburger');
const navList = document.getElementById('nav-list'); // Target the UL

hamburger.addEventListener('click', () => {
    navList.classList.toggle('show');
});


function changeImage(smallImg) {
    const fullImg = document.getElementById('imagebox');
    fullImg.src = smallImg.src;
}

// Cart management
function displayCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartContainer = document.getElementById('cart-container');
    if (!cartContainer) return;

    cartContainer.innerHTML = '';
    cart.forEach(item => {
        const cartItem = document.createElement('div');
        cartItem.classList.add('cart-item');
        cartItem.innerHTML = `
            <img src="${item.image}" alt="${item.name}">
            <h2>${item.name}</h2>
            <p>Price: ₱${parseFloat(item.price).toFixed(2)}</p>
            <span class="status">${item.status === 'pre-order' ? 'Pre-order' : 'In stock'}</span>
            <button class="remove-from-cart" data-id="${item.id}">Remove</button>
        `;
        cartContainer.appendChild(cartItem);
    });
}


displayCart();


document.querySelectorAll('.shareBtn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const pageTitle = document.title;
    const pageUrl = window.location.href;

    if (navigator.share) {
      try {
        await navigator.share({
          title: pageTitle,
          text: 'Check out this page!',
          url: pageUrl
        });
        console.log('Page shared successfully');
      } catch (err) {
        console.error('Error sharing via Web Share API:', err);
      }
    } else if (navigator.clipboard) {
      try {
        await navigator.clipboard.writeText(pageUrl);
        alert('Link copied to clipboard!');
      } catch (err) {
        alert('Could not copy link. Please copy manually: ' + pageUrl);
      }
    } else {
      const encodedUrl = encodeURIComponent(pageUrl);
      const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`;
      window.open(shareUrl, 'Share', 'width=600,height=400');
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {
    const addToCartButtons = document.querySelectorAll(".add-to-cart");

    addToCartButtons.forEach(button => {
        button.addEventListener("click", function () {
            const productId = this.getAttribute("data-id");
            const sizeDropdown = document.getElementById(`size-${productId}`);
            const selectedSize = sizeDropdown ? sizeDropdown.value : null;

            const item = {
                id: productId,
                name: this.getAttribute("data-name"),
                price: this.getAttribute("data-price").replace('₱', '').replace(',', ''),
                img: this.getAttribute("data-img"),
                size: selectedSize
            };

            addToCart(item);
            alert(`${item.name} (Size ${item.size}) added to cart!`);
        });
    });

    updateCartDisplay();
});

function addToCart(item) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Now checks ID and SIZE
    const existingItem = cart.find(product => product.id === item.id && product.size === item.size);

    if (existingItem) {
        existingItem.quantity = (existingItem.quantity || 1) + 1;
    } else {
        item.quantity = 1;
        cart.push(item);
    }

    localStorage.setItem('cart', JSON.stringify(cart));

    updateCartDisplay(); 
}


function updateCartDisplay() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

    // Update cart icon or badge
    const cartCount = document.querySelector("#cart-count");
    if (cartCount) {
        cartCount.textContent = totalItems;
    } 
}

// Toggle profile card
document.addEventListener("DOMContentLoaded", function () {
    const profileIcon = document.getElementById('profileIcon');
    const profileCard = document.getElementById('profileCard');

    if (profileIcon) {
        profileIcon.addEventListener('click', () => {
            profileCard.classList.toggle('hidden');
        });

        // Close card when clicking outside
        document.addEventListener('click', (e) => {
            if (!profileIcon.contains(e.target) && !profileCard.contains(e.target)) {
                profileCard.classList.add('hidden');
            }
        });
    }
});


  document.addEventListener('DOMContentLoaded', () => {
    const openBtn     = document.getElementById('openOrdersBtn');
    const closeBtn    = document.getElementById('closeModal');
    const ordersModal = document.getElementById('ordersModal');
    const content     = document.getElementById('ordersContent');

    openBtn.addEventListener('click', () => {
      ordersModal.style.display = 'flex';
      content.innerHTML = 'Loading...';
      fetch('orders_modal.php')
        .then(r => r.text())
        .then(html => content.innerHTML = html)
        .catch(() => content.innerHTML = 'Failed to load orders.');
    });

    closeBtn.addEventListener('click', () => {
      ordersModal.style.display = 'none';
    });

    window.addEventListener('click', e => {
      if (e.target === ordersModal) {
        ordersModal.style.display = 'none';
      }
    });
  });


document.addEventListener("DOMContentLoaded", () => {
  const starContainers = document.querySelectorAll(".star-rating");

  starContainers.forEach(container => {
    const stars = container.querySelectorAll("i");
    const productId = container.getAttribute("data-product-id");
    const messageBox = container.nextElementSibling;

    stars.forEach(star => {
      // Highlight stars on hover
      star.addEventListener("mouseover", () => {
        resetStars(stars);
        highlightStars(stars, star.dataset.value);
      });

      // Reset stars when mouse leaves
      container.addEventListener("mouseleave", () => {
        resetStars(stars);
      });

      // Click to submit rating
            star.addEventListener("click", () => {
        const rating = star.dataset.value;

        fetch("submit_review.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `product_id=${productId}&rating=${rating}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
            messageBox.innerHTML = `<small style="color:green;">Thanks for rating ${rating} stars!</small>`;
            setTimeout(() => {
                location.reload(); // 🔄 auto refresh the page after 1.5s
            }, 0);
            } else {
            messageBox.innerHTML = `<small style="color:red;">${data.error}</small>`;
            }
        })
        .catch(() => {
            messageBox.innerHTML = `<small style="color:red;">Error submitting review</small>`;
        });
      });
    });
  });

  function highlightStars(stars, value) {
    for (let i = 0; i < value; i++) {
      stars[i].classList.remove("fa-regular");
      stars[i].classList.add("fa-solid");
    }
  }

  function resetStars(stars) {
    stars.forEach(star => {
      star.classList.remove("fa-solid");
      star.classList.add("fa-regular");
    });
  }
});



</script>
</body>
</html>