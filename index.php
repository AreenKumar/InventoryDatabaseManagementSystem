<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Strength Tester and Generator</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #121212;
            color: #f5f5f5;
            padding: 20px;
        }
        input[type="password"], input[type="text"], input[type="date"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #333;
            background-color: #222;
            color: #fff;
            border-radius: 5px;
        }
        button {
            padding: 12px 20px;
            background-color: #6200ea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 0;
        }
        button:hover {
            background-color: #3700b3;
        }
        .strength {
            font-weight: bold;
            margin-top: 10px;
        }
        .suggestion {
            margin-top: 10px;
            font-size: 14px;
        }
        .progress-bar {
            width: 100%;
            height: 20px;
            background-color: #444;
            border-radius: 10px;
            margin-top: 10px;
        }
        .progress {
            height: 100%;
            border-radius: 10px;
            text-align: center;
            line-height: 20px;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #444;
        }
        th {
            background-color: #333;
        }
        tr:nth-child(even) {
            background-color: #2b2b2b;
        }
        #passwordInput {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        #generatedPasswords {
            margin-top: 20px;
        }
        .csv-btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h1>Password Strength Tester and Generator</h1>
    
    <div id="passwordInput">
        <label for="password">Enter Password:</label>
        <input type="password" id="password" name="password" onkeyup="checkStrength()" required>
    </div>
    
    <div id="strengthResult" class="strength"></div>
    <div id="crackLikelihood" class="suggestion"></div>
    
    <div id="strengthMeter" class="progress-bar">
        <div id="progress" class="progress"></div>
    </div>

    <h3>Generated Passwords Based on Personal Details:</h3>
    
    <div id="personalDetailsForm">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="age">Age:</label>
        <input type="text" id="age" name="age" required>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>

        <button type="button" onclick="generatePersonalPassword()">Generate Personal Password</button>
    </div>

    <div id="generatedPersonalPassword" class="strength"></div>
    
    <h3>Generated Passwords:</h3>
    <table id="passwordTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody id="generatedPasswords"></tbody>
    </table>
    
    <button type="button" onclick="generatePasswords()">Generate Secure Passwords</button>
    <button class="csv-btn" onclick="downloadCSV()">Download CSV</button>

    <script>
        // Password strength checker
        function checkStrength() {
            var password = document.getElementById('password').value;

            var strength = checkPasswordStrength(password);
            var likelihood = passwordLikelihood(password);

            document.getElementById('strengthResult').innerHTML = "Strength: " + strength;
            document.getElementById('crackLikelihood').innerHTML = "Crack Likelihood: " + likelihood;

            updateProgressBar(strength);
        }

        function checkPasswordStrength(password) {
            var strength = 0;
            if (password.length >= 8) strength++;
            if (/\d/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/\W|_/.test(password)) strength++;

            if (strength == 5) return "Very Strong";
            if (strength == 4) return "Strong";
            if (strength == 3) return "Medium";
            if (strength == 2) return "Weak";
            return "Very Weak";
        }

        function passwordLikelihood(password) {
            var lengthScore = password.length * 4;
            var complexityScore = 0;
            if (/\d/.test(password)) complexityScore += 5;
            if (/[A-Z]/.test(password)) complexityScore += 10;
            if (/[a-z]/.test(password)) complexityScore += 10;
            if (/\W|_/.test(password)) complexityScore += 15;

            var score = lengthScore + complexityScore;

            if (score >= 80) return "Highly Unlikely to be cracked";
            if (score >= 60) return "Unlikely to be cracked";
            if (score >= 40) return "Moderately likely to be cracked";
            return "Highly likely to be cracked";
        }

        function updateProgressBar(strength) {
            var progressBar = document.getElementById('progress');
            var strengthPercentage = 0;

            switch(strength) {
                case "Very Strong":
                    strengthPercentage = 100;
                    progressBar.style.backgroundColor = "#4caf50";
                    break;
                case "Strong":
                    strengthPercentage = 80;
                    progressBar.style.backgroundColor = "#8bc34a";
                    break;
                case "Medium":
                    strengthPercentage = 60;
                    progressBar.style.backgroundColor = "#ffeb3b";
                    break;
                case "Weak":
                    strengthPercentage = 40;
                    progressBar.style.backgroundColor = "#ff9800";
                    break;
                case "Very Weak":
                    strengthPercentage = 20;
                    progressBar.style.backgroundColor = "#f44336";
                    break;
            }

            progressBar.style.width = strengthPercentage + "%";
            progressBar.innerHTML = strengthPercentage + "%";
        }

        // Password generation from personal details
        function generatePersonalPassword() {
            var name = document.getElementById('name').value;
            var age = document.getElementById('age').value;
            var dob = document.getElementById('dob').value;

            var password = generatePasswordFromParams(name, age, dob);

            document.getElementById('generatedPersonalPassword').innerHTML = "Generated Password: " + password;
        }

        function generatePasswordFromParams(name, age, dob) {
            var dobNumber = dob.replace(/\D/g, ''); // Remove non-numeric characters

            var basePassword = name + age + dobNumber;
            var specialChars = ['!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '-', '_', '=', '+'];
            var password = '';

            for (var i = 0; i < basePassword.length; i++) {
                if (i % 3 === 0) {
                    password += specialChars[Math.floor(Math.random() * specialChars.length)];
                }
                password += Math.random() < 0.5 ? basePassword[i].toLowerCase() : basePassword[i].toUpperCase();
            }
            return password;
        }

        // Random password generation
        function generatePasswords() {
            var numPasswords = 5;
            var generatedPasswords = [];

            var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()-_=+[]{}|;:,.<>?';

            for (var i = 0; i < numPasswords; i++) {
                var password = '';
                for (var j = 0; j < 12; j++) {
                    password += characters.charAt(Math.floor(Math.random() * characters.length));
                }
                generatedPasswords.push(password);
            }

            var passwordList = generatedPasswords.map(function(password, index) {
                return `<tr><td>${index + 1}</td><td>${password}</td></tr>`;
            }).join('');

            document.getElementById('generatedPasswords').innerHTML = passwordList;
        }

        // CSV download function
        function downloadCSV() {
            var table = document.getElementById("passwordTable");
            var rows = table.querySelectorAll("tr");
            var csvContent = "data:text/csv;charset=utf-8,";

            rows.forEach(function(row, index) {
                var cols = row.querySelectorAll("td, th");
                var rowArray = [];
                cols.forEach(function(col) {
                    rowArray.push(col.textContent);
                });
                csvContent += rowArray.join(",") + "\n";
            });

            var encodedUri = encodeURI(csvContent);
            var link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "generated_passwords.csv");
            link.click();
        }
    </script>

</body>
</html>
