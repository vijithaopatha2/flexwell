<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workout Pricing</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/workout-pricing.css">
    <script>
        const ROOT = '<?=ROOT?>';
        function handlePayment(button) {
            console.log('Payment button clicked');
        }
    </script>
</head>
<body>
    <div class="container">
        <?php if(!empty($data['workoutPackages']) && is_array($data['workoutPackages'])): ?>
            <div class="pricing-row">
            <?php 
            $currentRow = 0;
            foreach ($data['workoutPackages'] as $index => $package): 
                $rowIndex = floor($index / 3); 
                
                // Start new row if needed
                if($rowIndex > $currentRow): 
                    $currentRow = $rowIndex;
                    echo '</div><div class="pricing-row">';
                endif;
                
                $positionIndex = $index % 3;
                $position = $positionIndex === 0 ? 'left' : ($positionIndex === 1 ? 'middle' : 'right');
            ?>
                <div class="pricing-card <?= $position ?>">
                    <div style="display: none;" id="id"><?= htmlspecialchars($package['id']) ?></div>                    
                    <div class="plan-title" id = "name"><?= htmlspecialchars($package['name']) ?></div>
                    <div class="description" data-description="<?= htmlspecialchars($package['description']) ?>" onclick="showDescriptionModal(this)">
                        <?= htmlspecialchars($package['description']) ?>
                    </div>
                    <div class="price" id="price">RS <?= htmlspecialchars($package['price']) ?></div>
            <div class="divider"></div>
            <div class="feature-list">
                <?php foreach ($package['features'] as $feature): ?>
                    <div class="feature-item"> 
                        <div class="check-icon"></div>
                        <span><?= htmlspecialchars($feature) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="button-container">
                <button class="btn btn-primary buy-now-btn" type = "button" onclick="buyNow(this);">Pay & Join Now</button>
                <button class="btn btn-secondary" onclick="window.location.href='<?=ROOT?>/Chat/planChat';">Chat with us</button>
            </div>
        </div>
            <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="error-message">No workout packages available.</div>
        <?php endif; ?>
    </div>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    <script>
        const ROOT = '<?=ROOT?>';
        function handlePayment(button) {
            console.log('Payment button clicked');
        }

        function showDescriptionModal(element) {
            const description = element.getAttribute('data-description');

            // Create the modal
            const modal = document.createElement('div');
            modal.className = 'description-modal';
            modal.innerHTML = `
                <div class="modal-content">
                    <span class="close-btn" onclick="closeModal(this)">&times;</span>
                    <p>${description}</p>
                </div>
            `;

            // Append the modal to the body
            document.body.appendChild(modal);
        }

        function closeModal(button) {
            const modal = button.closest('.description-modal');
            if (modal) {
                modal.remove();
            }
        }
    </script>
    <script src="<?=ROOT?>/assets/js/wdplans.js"></script>
</body>
</html>