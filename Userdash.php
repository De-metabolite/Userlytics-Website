 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyDashboard</title>
    <link rel="stylesheet" href="Userdash.css">
    <script src="https://kit.fontawesome.com/7475fc1420.js" crossorigin="anonymous"></script>

</head>
<body>
    <header>
        <div class="logo">
            <img src="IMG/UserlyticsLogo.png" alt="userlytics-logo">
        </div>
        <div class="nav">
            <nav>
                <a id="test" href="LOG.html" onclick="test()" target="_blank">Test Invitation</a>
                <a id="pay"onclick="pay()" href="">Payments</a>
                <a id="set" onclick="set()" href="">Settings</a>
                <a id="help" onclick="help()" href="">Help Center</a>
            </nav>
        </div>
        <div class="langpro">
            <i class="fa-solid fa-globe" style="color: grey; font-size: 12px;"></i>
            <select name="language" id="language">
                <option value="English">ENG</option>
                <option value="French">French</option>
                <option value="Spanish">Spanish</option>
                <option value="German">German</option>
                <option value="Italian">Italian</option>
            </select>
            <button onclick="prof()">Me</button>
         </div>

    
    </header>
    <div class="para">
        <div class="TestIV">
        <h3>Test Invitations</h3>

    </div>
        <div class="slide" style="display: none;" id="side">
       <ul> <li><ahref="">Profile</a></li></ul>
       <hr>
    <ul>

        <li><a href="Userlytics.php" class="logout" >Logout</a></li>
    </ul>
        

    </div>
    
    </div>
    <div class="all" id="active">
    <div class="category">
    <button id="but1">Available Tests</button>
    <button id="but2">Completed Tests</button>
    <button id="but3">Missed Tests</button>
    </div>
    </div>
    <script src="Userdash.js"></script>

    <div class="tasks" id="tasks">
        <div class="task">
            <div class="search">
                <input type="text" placeholder="Search...">
            </div>
            <div class="table">
                <table>
                    <tr>
                         <th class="testname">Test Name</th>
                         <th class="reward">Reward</th>
                         <th>Max Duration</th>
                         <th class="device">Device</th>
                         <th>Test Type</th>
                         <th>Invitation Date</th>
                    </tr>
                    <tr>
                        <td>Take This Test to Learn The Basics And Boost Your Tester Rating</td>
                        <td> £0</td>
                        <td>15 min</td>
                        <td class="device"><button><img src="IMG/mac-icon.svg"> <span><img src="IMG/windows-icon.svg"></span>  <span>Mac or Windows Computer</span></button></td>
                        <td>Unmoderated</td>
                        <td class="buttn">03/10/2025 <button><i class="fa-solid fa-play"></i> <span>Start Test</span></button></td>
                    </tr>
                   
                </table>
            </div>
        </div>
    </div>
    <div class="completed" id="completes" style="display:none">
        <div class="task">
            <div class="status">
                <p>Status</p>
                <select>
                    <option value="All">All</option>
                    <option value="Approved">Approved</option>
                    <option value="Paid">Paid</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="table">
                <table class="tab">
                    <tr>
                         <th class="testname">Device</th>
                         <th class="reward">Test Name</th>
                         <th>Revision Date</th>
                         <th>Reward</th>
                         <th class="stat">Status</th>
                         <th>Rating</th>
                    </tr>
                    <tr>
                        <td><button class="ton"><img src="IMG/multidevice-icon.svg"></button></td>
                        <td> Branding Colours and their Impacts(Quick survey)</td>
                        <td>29/09/2025</td>
                        <td>£3<td>
                        <td><button class="app"><span class="approved">Approved</span></button></td>
                       <td></td>
                    </tr>
                    <tr>
                        <td><button class="ton"><img src="IMG/mac-icon.svg"> <img src="IMG/windows-icon.svg"></button></td>
                        <td> Contactless Consumer Research(Quick survey)</td>
                        <td>20/09/2025</td>
                        <td>£5<td>
                        <td><button class="pay"><span class="paid">Paid</span></button></td>
                        <td></td>
                    </tr>
                   
                </table>
            </div>
        </div>
    </div>
    <div class="missed" id="missed" style="display:none">
        <div class="container">
            <div class="content">
                <div class="warn">
                <span class="icon">i</span>
                <p>Tests are accepted on a first come first served basis.Below is a list of tests that you were invited to, but did not complete because they were completed by other testers first.</p>
            </div>
                <p class="please"> Please check back later for new invitations!</p>
            </div>
        </div>
        <table class="tabmiss">
            <tr>
                <th>Devices</th>
                <th>Test Name</th>
                <th>Invitation Date</th>
                <th></th>
            </tr>
             <tr>
                <td><button class="ton"><img src="IMG/multidevice-icon.svg"></button></td>
                <td>Travel industry test</td>
                <td>29/09/2025</td>
                <td>We are sorry that this test is no longer available or has already completed.<td>
                
                    </tr>
                    <tr>
                        <td><button class="ton"><img src="IMG/mac-icon.svg"> <img src="IMG/windows-icon.svg"></button></td>
                        <td> Unmoderated Interview</td>
                        <td>30/09/2025</td>
                        <td>We are sorry that this test is no longer available or has already completed.<td>
              
                    </tr>

        </table>
    </div>
</body>
</html>