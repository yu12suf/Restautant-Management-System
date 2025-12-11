<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Restaurant.php';
require_once __DIR__ . '/models/Review.php';

$restaurantId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$database = new Database();
$db = $database->getConnection();
$restaurant = new Restaurant($db);
$restaurant->restaurant_id = $restaurantId;
$found = $restaurantId > 0 && $restaurant->readOne();
$imageUrl = '';
$averageRating = 0;
$reviews = [];

if ($found) {
    $imageUrl = $restaurant->image_url;
    // If image_url is empty or a local filename, map to a web image by name
    $isRemote = is_string($imageUrl) && (stripos($imageUrl, 'http://') === 0 || stripos($imageUrl, 'https://') === 0);
    if (!$isRemote) {
        $name = strtolower(trim($restaurant->name));
        $fallbacks = [
            'addis ababa restaurant' => 'https://upload.wikimedia.org/wikipedia/commons/3/36/Ethiopian_cuisine_injera_and_wats.jpg',
            'habesha restaurant' => 'https://upload.wikimedia.org/wikipedia/commons/6/67/Injera%2C_Ethiopian_flatbread.jpg',
            'yod abyssinia' => 'https://upload.wikimedia.org/wikipedia/commons/2/2d/Coffee_Ceremony_in_Ethiopia.jpg',
            'lucy ethiopian restaurant' => 'https://upload.wikimedia.org/wikipedia/commons/5/5d/Ethiopian_food.jpg',
            'kategna restaurant' => 'https://upload.wikimedia.org/wikipedia/commons/4/4f/Tibs_Ethiopian_dish.jpg'
        ];
        if (isset($fallbacks[$name])) {
            $imageUrl = $fallbacks[$name];
        } else {
            // Generic Ethiopian cuisine image fallback
            $imageUrl = 'https://upload.wikimedia.org/wikipedia/commons/3/36/Ethiopian_cuisine_injera_and_wats.jpg';
        }
    }
    // If remote URL, route through proxy to avoid cross-origin blocking
    $isRemoteFinal = is_string($imageUrl) && (stripos($imageUrl, 'http://') === 0 || stripos($imageUrl, 'https://') === 0);
    if ($isRemoteFinal) {
        $imageUrl = 'image_proxy.php?url=' . urlencode($imageUrl);
    }

    // Get restaurant reviews and average rating
    try {
        $review = new Review($db);
        $stmt = $review->readByRestaurant($restaurantId);
        $reviews = [];
        $totalRating = 0;
        $reviewCount = 0;

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reviews[] = [
                'review_id' => $row['review_id'],
                'user_id' => $row['user_id'],
                'username' => $row['username'],
                'rating' => $row['rating'],
                'comment' => $row['comment'],
                'created_at' => $row['created_at']
            ];
            $totalRating += $row['rating'];
            $reviewCount++;
        }

        $averageRating = $reviewCount > 0 ? round($totalRating / $reviewCount, 1) : 0;
    } catch (Exception $e) {
        // If reviews fail to load, continue without them
        error_log("Error loading reviews: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Details - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .star-rating {
            color: #ffc107;
            font-size: 1.2rem;
        }
        .star-rating .star {
            cursor: pointer;
            transition: color 0.2s;
        }
        .star-rating .star:hover,
        .star-rating .star.active {
            color: #ff9800;
        }
        .review-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .review-header {
            background-color: #f8f9fa;
            padding: 10px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .review-body {
            padding: 15px;
        }
        .no-reviews {
            text-align: center;
            color: #6c757d;
            padding: 40px 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Tourism Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking.php">Book a Table</a></li>
                    <li class="nav-item"><a class="nav-link" href="messages.php">Messages</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="my_reservations.php">My Reservations</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?php if($found): ?>
            <div class="row">
                <div class="col-md-8">
                    <h1 class="mb-3"><?php echo htmlspecialchars($restaurant->name); ?></h1>

                    <!-- Rating Display -->
                    <div class="mb-3">
                        <div class="star-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= $averageRating): ?>
                                    <i class="fas fa-star star active"></i>
                                <?php else: ?>
                                    <i class="far fa-star star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <span class="ms-2">
                            <?php if ($reviewCount > 0): ?>
                                <?php echo $averageRating; ?> out of 5 (<?php echo $reviewCount; ?> review<?php echo $reviewCount > 1 ? 's' : ''; ?>)
                            <?php else: ?>
                                No reviews yet
                            <?php endif; ?>
                        </span>
                    </div>

                    <p class="text-muted mb-2"><strong>Cuisine:</strong> <?php echo htmlspecialchars($restaurant->cuisine_type); ?></p>
                    <p class="text-muted mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($restaurant->address); ?></p>
                    <p class="text-muted mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($restaurant->phone); ?></p>
                    <p class="text-muted mb-4"><strong>Email:</strong> <?php echo htmlspecialchars($restaurant->email); ?></p>

                    <?php if(!empty($restaurant->description)): ?>
                        <h5>Description</h5>
                        <p><?php echo nl2br(htmlspecialchars($restaurant->description)); ?></p>
                    <?php endif; ?>

                    <?php if(!empty($restaurant->opening_hours)): ?>
                        <h5>Opening Hours</h5>
                        <p><?php echo nl2br(htmlspecialchars($restaurant->opening_hours)); ?></p>
                    <?php endif; ?>

                    <div class="mt-4">
                        <a href="booking.php?restaurant_id=<?php echo urlencode($restaurant->restaurant_id); ?>" class="btn btn-primary">Book a Table</a>
                        <a href="restaurants.php" class="btn btn-outline-secondary ms-2">Back to Restaurants</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php if(!empty($imageUrl)): ?>
                        <img src="<?php echo htmlspecialchars($imageUrl); ?>" alt="<?php echo htmlspecialchars($restaurant->name); ?>" class="img-fluid rounded" style="object-fit: cover; width: 100%; max-height: 280px;">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3>Customer Reviews</h3>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReviewModal">
                                <i class="fas fa-star me-1"></i>Write a Review
                            </button>
                        <?php else: ?>
                            <a href="login.php?redirect=restaurant_detail.php?id=<?php echo $restaurantId; ?>" class="btn btn-outline-primary">
                                <i class="fas fa-star me-1"></i>Login to Review
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Reviews List -->
                    <div id="reviews-container">
                        <?php if (empty($reviews)): ?>
                            <div class="no-reviews">
                                <i class="fas fa-star fa-3x mb-3 text-muted"></i>
                                <h5>No reviews yet</h5>
                                <p>Be the first to review this restaurant!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-card">
                                    <div class="review-header">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                                                <div class="star-rating mt-1">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <?php if ($i <= $review['rating']): ?>
                                                            <i class="fas fa-star star active"></i>
                                                        <?php else: ?>
                                                            <i class="far fa-star star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <small class="text-muted me-3">
                                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                                </small>
                                                <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review['user_id']): ?>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="#" onclick="editReview(<?php echo $review['review_id']; ?>, <?php echo $review['rating']; ?>, '<?php echo addslashes($review['comment']); ?>')">
                                                                <i class="fas fa-edit me-2"></i>Edit Review
                                                            </a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="#" onclick="deleteReview(<?php echo $review['review_id']; ?>)">
                                                                <i class="fas fa-trash me-2"></i>Delete Review
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="review-body">
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Restaurant not found or invalid ID.</div>
            <a href="restaurants.php" class="btn btn-secondary">Back to Restaurants</a>
        <?php endif; ?>
    </div>

    <!-- Add Review Modal -->
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="modal fade" id="addReviewModal" tabindex="-1" aria-labelledby="addReviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addReviewModalLabel">
                        <i class="fas fa-star me-1"></i>Write a Review for <?php echo htmlspecialchars($restaurant->name); ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="reviewForm">
                        <div class="mb-3">
                            <label class="form-label">Your Rating</label>
                            <div class="star-input" id="starRating">
                                <i class="far fa-star star" data-rating="1"></i>
                                <i class="far fa-star star" data-rating="2"></i>
                                <i class="far fa-star star" data-rating="3"></i>
                                <i class="far fa-star star" data-rating="4"></i>
                                <i class="far fa-star star" data-rating="5"></i>
                            </div>
                            <div class="form-text">Click on stars to rate (1 = Poor, 5 = Excellent)</div>
                        </div>
                        <div class="mb-3">
                            <label for="reviewComment" class="form-label">Your Review</label>
                            <textarea class="form-control" id="reviewComment" name="comment" rows="4" placeholder="Share your experience with this restaurant..."></textarea>
                        </div>
                        <div class="d-none">
                            <input type="hidden" id="restaurantId" value="<?php echo $restaurantId; ?>">
                            <input type="hidden" id="userRating" name="rating" value="">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitReview">
                        <i class="fas fa-paper-plane me-1"></i>Submit Review
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteReviewModal" tabindex="-1" aria-labelledby="deleteReviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteReviewModalLabel">
                        <i class="fas fa-exclamation-triangle me-1"></i>Confirm Review Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Are you sure you want to delete this review? This action cannot be undone and your review will be permanently removed from this restaurant's page.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="fas fa-trash me-1"></i>Delete Review
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Review Modal -->
    <div class="modal fade" id="editReviewModal" tabindex="-1" aria-labelledby="editReviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editReviewModalLabel">
                        <i class="fas fa-edit me-1"></i>Edit Your Review
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editReviewForm">
                        <div class="mb-3">
                            <label class="form-label">Your Rating</label>
                            <div class="star-input" id="editStarRating">
                                <i class="far fa-star star" data-rating="1"></i>
                                <i class="far fa-star star" data-rating="2"></i>
                                <i class="far fa-star star" data-rating="3"></i>
                                <i class="far fa-star star" data-rating="4"></i>
                                <i class="far fa-star star" data-rating="5"></i>
                            </div>
                            <div class="form-text">Click on stars to rate (1 = Poor, 5 = Excellent)</div>
                        </div>
                        <div class="mb-3">
                            <label for="editReviewComment" class="form-label">Your Review</label>
                            <textarea class="form-control" id="editReviewComment" name="comment" rows="4" placeholder="Share your experience with this restaurant..."></textarea>
                        </div>
                        <div class="d-none">
                            <input type="hidden" id="editReviewId">
                            <input type="hidden" id="editUserRating" name="rating" value="">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="updateReview">
                        <i class="fas fa-save me-1"></i>Update Review
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Tourism Management System</h5>
                    <p>Your one-stop solution for all tourism needs.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="restaurants.php" class="text-white">Restaurants</a></li>
                        <li><a href="booking.php" class="text-white">Book a Table</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li>Email: info@tourism.com</li>
                        <li>Phone: +1 234 567 8900</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 Tourism Management System. Group 3 - Restaurant Management.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Star rating interaction
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.star-input .star');
            const ratingInput = document.getElementById('userRating');
            const submitBtn = document.getElementById('submitReview');

            if (stars.length > 0) {
                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = parseInt(this.dataset.rating);
                        ratingInput.value = rating;

                        // Update visual state
                        stars.forEach((s, index) => {
                            if (index < rating) {
                                s.classList.remove('far');
                                s.classList.add('fas');
                            } else {
                                s.classList.remove('fas');
                                s.classList.add('far');
                            }
                        });
                    });

                    star.addEventListener('mouseenter', function() {
                        const rating = parseInt(this.dataset.rating);
                        stars.forEach((s, index) => {
                            if (index < rating) {
                                s.style.color = '#ff9800';
                            } else {
                                s.style.color = '#ffc107';
                            }
                        });
                    });
                });

                const starContainer = document.getElementById('starRating');
                if (starContainer) {
                    starContainer.addEventListener('mouseleave', function() {
                        const currentRating = parseInt(ratingInput.value) || 0;
                        stars.forEach((s, index) => {
                            if (index < currentRating) {
                                s.style.color = '#ff9800';
                            } else {
                                s.style.color = '#ffc107';
                            }
                        });
                    });
                }
            }

            // Review submission
            if (submitBtn) {
                submitBtn.addEventListener('click', function() {
                    const rating = document.getElementById('userRating').value;
                    const comment = document.getElementById('reviewComment').value.trim();
                    const restaurantId = document.getElementById('restaurantId').value;

                    if (!rating) {
                        alert('Please select a rating before submitting your review.');
                        return;
                    }

                    if (!comment) {
                        alert('Please write a review comment.');
                        return;
                    }

                    // Disable submit button
                    const submitButton = this;
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';

                    // Prepare form data
                    const formData = {
                        restaurant_id: parseInt(restaurantId),
                        rating: parseInt(rating),
                        comment: comment
                    };

                    // Submit review
                    fetch('api/review/create.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.message === 'Review created.') {
                            // Success
                            showToast('Review submitted successfully!', 'success');

                            // Close modal and reset form
                            const modal = bootstrap.Modal.getInstance(document.getElementById('addReviewModal'));
                            if (modal) {
                                modal.hide();
                            }
                            document.getElementById('reviewForm').reset();

                            // Reset star display
                            document.querySelectorAll('.star-input .star').forEach(star => {
                                star.classList.remove('fas');
                                star.classList.add('far');
                            });

                            // Reload page to show the new review
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        } else {
                            throw new Error(data.message || 'Failed to submit review');
                        }
                    })
                    .catch(error => {
                        console.error('Error submitting review:', error);
                        showToast('Error submitting review: ' + error.message, 'danger');
                    })
                    .finally(() => {
                        // Re-enable submit button
                        submitButton.disabled = false;
                        submitButton.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Review';
                    });
                });
            }
        });

        // Toast notification function
        function showToast(message, type = 'success') {
            // Create toast container if it doesn't exist
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toastContainer';
                toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                toastContainer.style.zIndex = '1050';
                document.body.appendChild(toastContainer);
            }

            // Create unique toast ID
            const toastId = 'reviewToast-' + Date.now();

            // Create toast HTML
            const toastClass = type === 'success' ? 'bg-success' : 'bg-danger';
            const toastHtml = `
                <div id="${toastId}" class="toast align-items-center text-white ${toastClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;

            // Add toast to container
            toastContainer.insertAdjacentHTML('beforeend', toastHtml);

            // Show the toast
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                autohide: true,
                delay: 3000
            });
            toast.show();

            // Remove toast from DOM after it's hidden
            toastElement.addEventListener('hidden.bs.toast', function () {
                toastElement.remove();
            });
        }

        // Delete review function
        let deleteReviewId = null; // Store the review ID for modal confirmation

        function showDeleteConfirmation(reviewId) {
            deleteReviewId = reviewId;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteReviewModal'));
            deleteModal.show();
        }

        function deleteReview(reviewId) {
            showDeleteConfirmation(reviewId);
        }

        // Edit review function
        function editReview(reviewId, currentRating, currentComment) {
            document.getElementById('editReviewId').value = reviewId;
            document.getElementById('editReviewComment').value = currentComment;
            const editRatingInput = document.getElementById('editUserRating');
            editRatingInput.value = currentRating;

            const editStars = document.querySelectorAll('#editStarRating .star');
            editStars.forEach((star, index) => {
                if (index < currentRating) {
                    star.classList.remove('far');
                    star.classList.add('fas');
                } else {
                    star.classList.remove('fas');
                    star.classList.add('far');
                }
            });
            const editModal = new bootstrap.Modal(document.getElementById('editReviewModal'));
            editModal.show();
        }

        function executeDeleteReview(reviewId) {
            // Disable any buttons during deletion
            const reviewCards = document.querySelectorAll('.review-card');
            reviewCards.forEach(card => {
                const buttons = card.querySelectorAll('button, a');
                buttons.forEach(btn => btn.disabled = true);
            });

            // Prepare delete data
            const deleteData = {
                review_id: reviewId
            };

            console.log('Delete request data:', deleteData);

            // Submit delete request
            fetch('api/review/delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(deleteData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Delete response:', data);
                if (data.message === 'Review deleted.') {
                    // Success
                    showToast('Review deleted successfully!', 'success');

                    // Remove the review card from DOM
                    // Method 1: Direct search by the review ID in onclick
                    const deleteLink = document.querySelector(`a[onclick*="deleteReview(${reviewId})"]`);
                    console.log('Method 1 - Delete link found:', !!deleteLink);

                    if (deleteLink) {
                        const reviewCard = deleteLink.closest('.review-card');
                        if (reviewCard) {
                            console.log('Method 1 - Found review card, removing...');
                            reviewCard.remove();
                        } else {
                            console.log('Method 1 - No parent review card found');
                        }
                    } else {
                        console.log('Method 1 - No delete link found, trying alternative approach...');

                        // Method 2: Search through all review cards
                        const allReviewCards = document.querySelectorAll('.review-card');
                        console.log('Method 2 - Total review cards found:', allReviewCards.length);

                        let reviewRemoved = false;
                        allReviewCards.forEach((card, index) => {
                            const deleteLinks = card.querySelectorAll('a[onclick*="deleteReview"]');
                            deleteLinks.forEach(link => {
                                const onclickAttr = link.getAttribute('onclick');
                                if (onclickAttr && onclickAttr.includes(`deleteReview(${reviewId})`)) {
                                    console.log(`Method 2 - Found matching card ${index}, removing...`);
                                    card.remove();
                                    reviewRemoved = true;
                                }
                            });
                        });

                        if (!reviewRemoved) {
                            console.log('Method 2 - Could not find review card to remove');
                            setTimeout(() => location.reload(), 500); // Fallback reload
                        }
                    }

                    // Check if no reviews left
                    const remainingReviews = document.querySelectorAll('.review-card');
                    console.log('Remaining review cards:', remainingReviews.length);
                    if (remainingReviews.length === 0) {
                        console.log('No reviews left, reloading page...');
                        location.reload(); // Reload to show "no reviews" message
                    }
                } else {
                    throw new Error(data.message || 'Failed to delete review');
                }
            })
            .catch(error => {
                console.error('Error deleting review:', error);
                showToast('Error deleting review: ' + error.message, 'danger');
            })
            .finally(() => {
                // Re-enable buttons
                const reviewCards = document.querySelectorAll('.review-card');
                reviewCards.forEach(card => {
                    const buttons = card.querySelectorAll('button, a');
                    buttons.forEach(btn => btn.disabled = false);
                });
            });
        }

        // Initialize delete confirmation modal
        document.addEventListener('DOMContentLoaded', function() {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', function() {
                    if (deleteReviewId) {
                        executeDeleteReview(deleteReviewId);
                        const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteReviewModal'));
                        if (deleteModal) {
                            deleteModal.hide();
                        }
                        deleteReviewId = null; // Reset
                    }
                });
            }
        });

        // Initialize edit star rating interaction
        document.addEventListener('DOMContentLoaded', function() {
            const editStars = document.querySelectorAll('#editStarRating .star');
            const editRatingInput = document.getElementById('editUserRating');
            const updateBtn = document.getElementById('updateReview');

            if (editStars.length > 0) {
                editStars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = parseInt(this.dataset.rating);
                        editRatingInput.value = rating;

                        // Update visual state
                        editStars.forEach((s, index) => {
                            if (index < rating) {
                                s.classList.remove('far');
                                s.classList.add('fas');
                            } else {
                                s.classList.remove('fas');
                                s.classList.add('far');
                            }
                        });
                    });

                    star.addEventListener('mouseenter', function() {
                        const rating = parseInt(this.dataset.rating);
                        editStars.forEach((s, index) => {
                            if (index < rating) {
                                s.style.color = '#ff9800';
                            } else {
                                s.style.color = '#ffc107';
                            }
                        });
                    });
                });

                const editStarContainer = document.getElementById('editStarRating');
                if (editStarContainer) {
                    editStarContainer.addEventListener('mouseleave', function() {
                        const currentRating = parseInt(editRatingInput.value) || 0;
                        editStars.forEach((s, index) => {
                            if (index < currentRating) {
                                s.style.color = '#ff9800';
                            } else {
                                s.style.color = '#ffc107';
                            }
                        });
                    });
                }
            }

            // Update review submission
            if (updateBtn) {
                updateBtn.addEventListener('click', function() {
                    const rating = document.getElementById('editUserRating').value;
                    const comment = document.getElementById('editReviewComment').value.trim();
                    const reviewId = document.getElementById('editReviewId').value;

                    if (!rating) {
                        alert('Please select a rating before updating your review.');
                        return;
                    }

                    if (!comment) {
                        alert('Please write a review comment.');
                        return;
                    }

                    // Disable update button
                    const updateButton = this;
                    updateButton.disabled = true;
                    updateButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...';

                    // Prepare form data
                    const formData = {
                        review_id: parseInt(reviewId),
                        rating: parseInt(rating),
                        comment: comment
                    };

                    console.log('Update request data:', formData);

                    // Submit update request
                    fetch('api/review/update.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Update response:', data);
                        if (data.message === 'Review updated.') {
                            // Success
                            showToast('Review updated successfully!', 'success');

                            // Close modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('editReviewModal'));
                            if (modal) {
                                modal.hide();
                            }

                            // Reload page to show updated review
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        } else {
                            throw new Error(data.message || 'Failed to update review');
                        }
                    })
                    .catch(error => {
                        console.error('Error updating review:', error);
                        showToast('Error updating review: ' + error.message, 'danger');
                    })
                    .finally(() => {
                        // Re-enable update button
                        updateButton.disabled = false;
                        updateButton.innerHTML = '<i class="fas fa-save me-1"></i>Update Review';
                    });
                });
            }
        });
    </script>
</body>
</html>