<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Reviews | [YourPlatformName]</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />

  <style>
    :root {
      --primary: #19c6b7;
      --accent: #ffcc00;
      --ink: #0b2239;
      --muted: #5b6b7a;
      --bg: #f7fbfc;
      --card: #ffffff;
    }

    body {
      background-color: var(--bg);
      font-family: 'Segoe UI', sans-serif;
      color: var(--ink);
    }

    .header {
      background: linear-gradient(to right, #0b2239, #1a3655);
      padding: 80px 20px;
      text-align: center;
      color: var(--card);
    }

    .header h1 {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .header p {
      font-size: 1.2rem;
      opacity: 0.9;
      max-width: 700px;
      margin: 0 auto;
    }

    .reviews-container {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }
    
    .section-header h2 {
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .add-review-btn {
      background-color: var(--primary);
      color: var(--card);
      border: none;
      padding: 10px 25px;
      border-radius: 50px;
      font-weight: 600;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .add-review-btn:hover {
      background-color: #16ad9e;
      transform: translateY(-2px);
    }

    .review-card {
      background-color: var(--card);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      margin-bottom: 25px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .review-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .review-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      flex-wrap: wrap;
    }
    
    .review-header h5 {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .review-rating .fa-star, .review-rating .fa-star-half-alt {
      color: var(--accent);
    }

    .review-date {
      color: var(--muted);
      font-size: 0.9rem;
    }

    .review-text {
      color: var(--muted);
      line-height: 1.6;
      font-size: 1rem;
    }

    .review-actions {
      margin-top: 15px;
    }

    .review-actions .btn {
      font-size: 0.9rem;
      margin-right: 10px;
      padding: 8px 15px;
      border-radius: 50px;
    }
    
    .edit-btn {
      background-color: #f0f4f2;
      color: var(--ink);
      border: 1px solid #d0e0ff;
    }
    
    .delete-btn {
      background-color: #fcebeb;
      color: #dc3545;
      border: 1px solid #f8d7da;
    }
    
    .no-reviews-message {
      text-align: center;
      padding: 50px 20px;
      background-color: var(--card);
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }
    
    /* Simple Modal for Confirmation */
    .modal {
      display: none;
      position: fixed;
      z-index: 1050;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
      padding-top: 100px;
    }
    
    .modal-content {
      background-color: var(--card);
      margin: auto;
      padding: 30px;
      border-radius: 12px;
      max-width: 400px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      text-align: center;
    }
    
    .modal-content p {
        margin-bottom: 20px;
    }
    
    .modal-actions button {
        margin: 0 5px;
    }
    
  </style>
</head>
<body>

  <div class="header" data-aos="fade-in">
    <h1>My Reviews</h1>
    <p>View and manage the reviews you've written for companies and jobs on our platform.</p>
  </div>

  <div class="reviews-container">
    <div class="section-header">
        <h2 data-aos="fade-up">Your Written Reviews</h2>
        <button class="add-review-btn" onclick="addReview()">
            <i class="fas fa-plus-circle me-2"></i>Add New Review
        </button>
    </div>

    <div id="reviewsList">
      <!-- Review Card 1 -->
      <div class="review-card" data-aos="fade-up" data-review-id="1">
        <div class="review-header">
          <h5>Tech Solutions Inc.</h5>
          <div class="review-rating">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
        </div>
        <p class="review-text">
          "A great place to work with a focus on innovation and employee growth. The team is very supportive, and the projects are challenging and rewarding."
        </p>
        <div class="review-actions">
          <button class="btn btn-sm edit-btn" onclick="editReview(1)">Edit</button>
          <button class="btn btn-sm delete-btn" onclick="showDeleteConfirm(1)">Delete</button>
        </div>
      </div>
      
      <!-- Review Card 2 -->
      <div class="review-card" data-aos="fade-up" data-review-id="2">
        <div class="review-header">
          <h5>Digital Marketing Agency</h5>
          <div class="review-rating">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-alt"></i>
            <i class="fa-regular fa-star"></i>
          </div>
        </div>
        <p class="review-text">
          "The company culture is very dynamic, but work-life balance can be a challenge during peak seasons. Good opportunities for learning and development."
        </p>
        <div class="review-actions">
          <button class="btn btn-sm edit-btn" onclick="editReview(2)">Edit</button>
          <button class="btn btn-sm delete-btn" onclick="showDeleteConfirm(2)">Delete</button>
        </div>
      </div>
    </div>
    
    <div id="noReviewsMessage" class="no-reviews-message" style="display: none;">
        <i class="fas fa-comment-dots fa-3x text-muted mb-3"></i>
        <h3>No Reviews Yet</h3>
        <p class="text-muted">You haven't written any reviews. Share your experience with a company or job!</p>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <p>Are you sure you want to delete this review?</p>
      <div class="modal-actions">
        <button class="btn btn-sm btn-outline-secondary" onclick="closeModal()">Cancel</button>
        <button id="confirmDeleteBtn" class="btn btn-sm btn-danger">Delete</button>
      </div>
    </div>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
    
    let currentReviewIdToDelete = null;

    function showDeleteConfirm(reviewId) {
        currentReviewIdToDelete = reviewId;
        document.getElementById('deleteModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('deleteModal').style.display = 'none';
        currentReviewIdToDelete = null;
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (currentReviewIdToDelete) {
            const reviewCard = document.querySelector(`.review-card[data-review-id='${currentReviewIdToDelete}']`);
            if (reviewCard) {
                reviewCard.remove();
            }
            closeModal();
            checkReviewCount();
        }
    });

    function addReview() {
        alert("This would open a form to add a new review!");
    }
    
    function editReview(reviewId) {
        alert(`This would open an editor for review ID: ${reviewId}`);
    }
    
    function checkReviewCount() {
        const reviews = document.querySelectorAll('.review-card');
        const noReviewsMessage = document.getElementById('noReviewsMessage');
        if (reviews.length === 0) {
            noReviewsMessage.style.display = 'block';
        } else {
            noReviewsMessage.style.display = 'none';
        }
    }
    
    checkReviewCount();
    
  </script>

</body>
</html>
