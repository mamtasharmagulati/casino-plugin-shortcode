<div class="casino-card casino-card-<?php echo esc_attr( $layout ); ?>">
    <div class="casino-card-logo">
        <img src="<?php echo isset($data['logo_url']) ? esc_url($data['logo_url']) : ''; ?>" alt="Casino Logo">
    </div>
    <div class="casino-card-stats">
        <div class="stat-item">
            <span><img src="<?php echo plugins_url( '../assets/img/percentage.png', __FILE__ );""; ?>" ></span>
            <div>
                <p class="stat-label">Average RTP</p>
                <p class="stat-value"><?php echo (isset($data['average_rtp']) ? number_format($data['average_rtp'], 1) . "%" : '') . "<br>";?></p>
            </div>
        </div>
        <div class="stat-item">
            <span><img src="<?php echo plugins_url( '../assets/img/euro.png', __FILE__ );""; ?>"></span>
            <div>
                <p class="stat-label">Biggest win/month</p>
                <p class="stat-value"><?php echo (isset($data['biggest_win_month']) ? number_format($data['biggest_win_month'])." €" : '') . "<br>";?> </p>
            </div>
        </div>
        <div class="stat-item">
            <span><img src="<?php echo plugins_url( '../assets/img/alarm.png', __FILE__ );""; ?>"> </span>
            <div>
                <p class="stat-label">Payment delay</p>
                <p class="stat-value"><?php echo (isset($data['payment_delay_hours']) ? number_format($data['payment_delay_hours']) . " heures" : '') . "<br>"; ?> </p>
            </div>
        </div>
        <div class="stat-item">
            <span><img src="<?php echo plugins_url( '../assets/img/refresh.png', __FILE__ );""; ?>"> </span>
            <div>
                <p class="stat-label">Monthly Withdrawal</p>
                <p class="stat-value"><?php echo (isset($data['monthly_withdrawal_limit']) ? number_format($data['monthly_withdrawal_limit'])." €" : '') . "<br>"; ?> </p>
            </div>
        </div>
        <div class="stat-item">
            <span><img src="<?php echo plugins_url( '../assets/img/check.png', __FILE__ );""; ?>" ></span>
            <div>
                <p class="stat-label">Validated withdrawals</p>
                <p class="stat-value"><?php echo (isset($data['validated_withdrawals_value']) ? number_format($data['validated_withdrawals_value'])." €" : '') . "<br>"; ?></p>
            </div>
        </div>
        <div class="stat-item">
            <span><img src="<?php echo plugins_url( '../assets/img/download.png', __FILE__ );""; ?>" ></span>
            <div>
                <p class="stat-label">Number of monthly withdrawals</p>
                <p class="stat-value"><?php echo (isset($data['monthly_withdrawals_number']) ? number_format($data['monthly_withdrawals_number']) : '') . "<br>"; ?></p>
            </div>
        </div>
        <a href="#" class="casino-card-btn">Play Now</a>
    </div>
</div>