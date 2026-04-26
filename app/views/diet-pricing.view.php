<!DOCTYPE html>
<html>
  <head>
    <title>Diet Pricing</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/diet-pricing.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/workout-pricing.css">

    <script>
          const ROOT = '<?=ROOT?>';
          function handlePayment(button) {
              console.log('Payment button clicked');
          }
      </script>
    <script src="<?=ROOT?>/assets/js/diet-pricing.js"></script>
  </head>
  <body>
    <div class="container">
        <?php if(!empty($data['dietPackages']) && is_array($data['dietPackages'])): ?>
            <div class="pricing-row">
            <?php 
            $currentRow = 0;
            foreach ($data['dietPackages'] as $index => $package): 
                $rowIndex = floor((int)$index / 3); 
                
                // Start new row if needed
                if($rowIndex > $currentRow): 
                    $currentRow = $rowIndex;
                    echo '</div><div class="pricing-row">';
                endif;
                
                $positionIndex = (int)$index % 3;
                $position = $positionIndex === 0 ? 'left' : ($positionIndex === 1 ? 'middle' : 'right');
            ?>
                <div class="pricing-card <?= $position ?>">
                    <div style="display: none;" id="id"><?= htmlspecialchars($package['id']) ?></div>                    
                    <div class="plan-title" id = "name"><?= htmlspecialchars($package['name']) ?></div>
                    <div class="description"><?= htmlspecialchars($package['description']) ?></div>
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
                <button class="btn btn-secondary">Request meeting</button>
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
    </script>
    <script src="<?=ROOT?>/assets/js/wdplans.js"></script>
    
  </body>
</html>