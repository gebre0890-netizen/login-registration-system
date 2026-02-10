<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page - Dashboard</title>
</head>
<body style="
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
">

    <div style="
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        padding: 50px 40px;
        width: 90%;
        max-width: 800px;
        text-align: center;
        position: relative;
    ">
        <!-- Logout Button -->
        <a href="login.php" style="
            position: absolute;
            top: 25px;
            right: 30px;
            text-decoration: none;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(255, 65, 108, 0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: auto;
        " onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(255, 65, 108, 0.4)'" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(255, 65, 108, 0.3)'">
            <svg style="width: 20px; height: 20px; margin-right: 8px;" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"></path>
            </svg>
            Logout
        </a>

        <!-- Welcome Section -->
        <div style="margin-top: 30px;">
            <div style="
                width: 120px;
                height: 120px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 50%;
                margin: 0 auto 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            ">
                <svg style="width: 60px; height: 60px;" fill="white" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                </svg>
            </div>
            
            <h1 style="
                color: #333;
                font-size: 3.2rem;
                margin-bottom: 15px;
                font-weight: 700;
                background: linear-gradient(45deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            ">
                Welcome Back!
            </h1>
            
            <p style="
                color: #666;
                font-size: 1.2rem;
                max-width: 600px;
                margin: 0 auto 40px;
                line-height: 1.6;
            ">
                You have successfully logged into your account. 
                We're glad to see you again. Manage your profile, check notifications, 
                or explore new features.
            </p>
            
            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                margin-top: 40px;
            ">
                <div style="
                    background: #f8f9fa;
                    padding: 25px 20px;
                    border-radius: 12px;
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                    transition: transform 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)'" 
                onmouseout="this.style.transform='translateY(0)'">
                    <div style="
                        background: #e3f2fd;
                        width: 50px;
                        height: 50px;
                        border-radius: 12px;
                        margin: 0 auto 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">
                        <svg style="width: 24px; height: 24px;" fill="#667eea" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <h3 style="margin: 0; color: #444; font-size: 1.1rem;">My Profile</h3>
                    <p style="color: #777; font-size: 0.9rem; margin-top: 8px;">View and edit your personal information</p>
                </div>
                
                <div style="
                    background: #f8f9fa;
                    padding: 25px 20px;
                    border-radius: 12px;
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                    transition: transform 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)'" 
                onmouseout="this.style.transform='translateY(0)'">
                    <div style="
                        background: #f3e5f5;
                        width: 50px;
                        height: 50px;
                        border-radius: 12px;
                        margin: 0 auto 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">
                        <svg style="width: 24px; height: 24px;" fill="#9c27b0" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 style="margin: 0; color: #444; font-size: 1.1rem;">Messages</h3>
                    <p style="color: #777; font-size: 0.9rem; margin-top: 8px;">Check your latest notifications</p>
                </div>
                
                <div style="
                    background: #f8f9fa;
                    padding: 25px 20px;
                    border-radius: 12px;
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                    transition: transform 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)'" 
                onmouseout="this.style.transform='translateY(0)'">
                    <div style="
                        background: #e8f5e9;
                        width: 50px;
                        height: 50px;
                        border-radius: 12px;
                        margin: 0 auto 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">
                        <svg style="width: 24px; height: 24px;" fill="#4caf50" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 style="margin: 0; color: #444; font-size: 1.1rem;">Activity</h3>
                    <p style="color: #777; font-size: 0.9rem; margin-top: 8px;">Track your recent activities</p>
                </div>
            </div>
            
            <div style="
                margin-top: 50px;
                padding-top: 30px;
                border-top: 1px solid #eee;
            ">
                <p style="
                    color: #888;
                    font-size: 0.95rem;
                    margin: 0;
                ">
                    Last login: Today at 
                    <span id="current-time" style="color: #667eea; font-weight: 600;"></span>
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Display current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            document.getElementById('current-time').textContent = timeString;
        }
        
        updateTime();
        setInterval(updateTime, 60000); // Update every minute
    </script>
</body>
</html>