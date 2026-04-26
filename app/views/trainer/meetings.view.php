<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Meetings</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/meetings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <!-- Meeting Requests Section -->
        <div class="meetings-container">
            <h1><i class="fas fa-calendar-alt"></i> Meeting Requests</h1>
            
            <?php if(isset($data['meeting']) && is_array($data['meeting']) && count($data['meeting']) > 0): ?>
                <div class="meetings-grid">
                    <?php foreach ($data['meeting'] as $meeting): ?>
                        <div class="meeting-card pending">
                            <div class="meeting-header">
                                <h3><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($meeting->UserName); ?></h3>
                                <span class="status-badge">pending</span>
                            </div>
                            <div class="meeting-details">
                                <p class="detail">
                                    <span class="icon"><i class="fas fa-calendar-day"></i></span> 
                                    <?php echo htmlspecialchars($meeting->Date); ?>
                                </p>
                                <p class="detail">
                                    <span class="icon"><i class="fas fa-clock"></i></span> 
                                    <?php echo htmlspecialchars($meeting->Time); ?>
                                </p>
                                <p class="detail">
                                    <span class="icon"><i class="fas fa-hourglass-half"></i></span> 
                                    1h
                                </p>
                                <div class="action-buttons">
                                    <form action="<?=ROOT?>/MeetingController/approveMeeting/<?=$meeting->Meeting_Id?>" method="POST" style="display: inline;">
                                        <input type="hidden" name="meeting_id" value="<?=$meeting->Meeting_Id?>">
                                        <button type="submit" class="approve-button">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="<?=ROOT?>/MeetingController/rejectMeeting/<?=$meeting->Meeting_Id?>" method="POST" style="display: inline;">
                                        <button type="submit" class="reject-button">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-meetings-container">
                    <div class="no-meetings pending-empty">
                        <i class="fas fa-calendar-times"></i>
                        <h3>No Pending Requests</h3>
                        <p>You don't have any pending meeting requests at the moment.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Approved Meetings Section -->
        <div class="meetings-container">
            <h1><i class="fas fa-handshake"></i> Scheduled Meetings</h1>
            
            <?php if(isset($data['approved_meetings']) && is_array($data['approved_meetings']) && count($data['approved_meetings']) > 0): ?>
                <div class="meetings-grid">
                    <?php foreach ($data['approved_meetings'] as $meeting): ?>
                        <div class="meeting-card scheduled">
                            <div class="meeting-header">
                                <h3><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($meeting->ClientName); ?></h3>
                                <span class="status-badge">scheduled</span>
                            </div>
                            <div class="meeting-details">
                                <p class="detail">
                                    <span class="icon"><i class="fas fa-calendar-day"></i></span> 
                                    <?php echo htmlspecialchars($meeting->Date); ?>
                                </p>
                                <p class="detail">
                                    <span class="icon"><i class="fas fa-clock"></i></span> 
                                    <?php echo htmlspecialchars($meeting->Time); ?>
                                </p>
                                <p class="detail">
                                    <span class="icon"><i class="fas fa-hourglass-half"></i></span> 
                                    1h
                                </p>
                                <a href="<?php echo htmlspecialchars($meeting->MeetingLink); ?>" target="_blank" class="join-button">
                                    <i class="fas fa-video"></i> JOIN MEETING
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-meetings-container">
                    <div class="no-meetings scheduled-empty">
                        <i class="fas fa-calendar-check"></i>
                        <h3>No Scheduled Meetings</h3>
                        <p>You don't have any upcoming meetings scheduled at the moment.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        .meetings-container {
            padding: 25px;
            margin-bottom: 40px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .meetings-container h1 {
            color: #fff;
            margin-bottom: 25px;
            font-size: 26px;
            border-left: 4px solid var(--accent-yellow);
            padding-left: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .meetings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .meeting-card {
            background: linear-gradient(145deg, var(--secondary-bg), var(--card-bg));
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
        }

        .meeting-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-yellow), var(--accent-blue));
            opacity: 0.7;
        }

        .scheduled.meeting-card::before {
            background: linear-gradient(90deg, var(--success-green), var(--accent-blue));
        }

        .meeting-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .meeting-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .meeting-header h3 {
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .pending .status-badge {
            background: rgba(255, 215, 0, 0.15);
            color: var(--accent-yellow);
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .scheduled .status-badge {
            background: rgba(46, 204, 113, 0.15);
            color: var(--success-green);
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .meeting-details {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .detail {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-secondary);
            font-size: 15px;
        }

        .detail .icon {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .approve-button, .reject-button, .join-button {
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .approve-button {
            background: var(--success-green);
            color: white;
            flex: 1;
            justify-content: center;
        }

        .reject-button {
            background: var(--accent-red);
            color: white;
            flex: 1;
            justify-content: center;
        }

        .join-button {
            background: var(--accent-blue);
            color: white;
            text-decoration: none;
            text-align: center;
            justify-content: center;
            width: 100%;
            margin-top: 10px;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .approve-button:hover, .reject-button:hover, .join-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .no-meetings-container {
            display: flex;
            justify-content: center;
            width: 100%;
            min-height: 200px;
        }

        .no-meetings {
            text-align: center;
            padding: 40px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            width: 100%;
            max-width: 500px;
            margin: 20px auto;
            border: 1px dashed rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        .no-meetings i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.8;
        }
        
        .pending-empty i {
            color: var(--accent-yellow);
        }

        .scheduled-empty i {
            color: var(--success-green);
        }

        .no-meetings h3 {
            font-size: 24px;
            margin-bottom: 12px;
            font-weight: 600;
            color: #ffffff;
        }

        .no-meetings p {
            opacity: 0.8;
            font-size: 16px;
            max-width: 300px;
            line-height: 1.5;
            color: #e0e0e0;
        }

        @media (max-width: 768px) {
            .meetings-grid {
                grid-template-columns: 1fr;
            }
            
            .meetings-container {
                padding: 15px;
            }
        }
    </style>
    
    <!-- Add this script to ensure the "no meetings" message is displayed correctly -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if there are any meeting requests
            const pendingMeetings = <?= isset($data['meeting']) && is_array($data['meeting']) && count($data['meeting']) > 0 ? 'true' : 'false' ?>;
            
            // Check if there are any scheduled meetings
            const scheduledMeetings = <?= isset($data['approved_meetings']) && is_array($data['approved_meetings']) && count($data['approved_meetings']) > 0 ? 'true' : 'false' ?>;
            
            // Make sure the "no meetings" containers are visible when needed
            if (!pendingMeetings) {
                document.querySelector('.meetings-container:first-of-type .no-meetings-container').style.display = 'flex';
            }
            
            if (!scheduledMeetings) {
                document.querySelector('.meetings-container:last-of-type .no-meetings-container').style.display = 'flex';
            }
        });
    </script>
</body>
</html>