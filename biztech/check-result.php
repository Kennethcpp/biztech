<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Result Sheet Generator - Exact Match</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab {
            padding: 12px 24px;
            background: #fff;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px 5px 0 0;
            transition: background 0.3s;
        }

        .tab.active {
            background: #2c5aa0;
            color: white;
        }

        .tab-content {
            display: none;
            background: white;
            padding: 30px;
            border-radius: 0 5px 5px 5px;
        }

        .tab-content.active {
            display: block;
        }

        /* Admin Form Styles */
        .form-section {
            margin-bottom: 30px;
        }

        .form-section h3 {
            color: #2c5aa0;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #2c5aa0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .subject-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
            align-items: end;
        }

        .subject-row input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .add-subject-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        .generate-btn {
            background: #2c5aa0;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }

        .generate-btn:hover {
            background: #1e3a6d;
        }

        /* Result Sheet Styles - EXACT MATCH */
        .result-sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            padding: 10mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            align-items: flex-start;
            margin-bottom: 8px;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }

        .logo {
            width: 70px;
            height: 70px;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .logo svg {
            width: 100%;
            height: 100%;
        }

        .school-info {
            flex: 1;
            text-align: center;
        }

        .school-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 2px;
            letter-spacing: 0.5px;
        }

        .school-address {
            font-size: 9px;
            margin-bottom: 1px;
        }

        .school-contact {
            font-size: 8.5px;
            color: #c41e3a;
        }

        .school-motto {
            font-size: 8px;
            font-style: italic;
            margin-top: 1px;
        }

        .photo-box {
            width: 70px;
            height: 85px;
            border: 2px solid #000;
            margin-left: 15px;
            flex-shrink: 0;
        }

        .report-title {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin: 8px 0;
            font-size: 11px;
        }

        .student-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3px 8px;
            margin-bottom: 8px;
            font-size: 8.5px;
        }

        .student-info-item {
            display: flex;
        }

        .student-info-item strong {
            margin-right: 4px;
        }

        .main-content {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
        }

        .left-section {
            flex: 2;
        }

        .right-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        /* Cognitive Table - EXACT MATCH */
        .cognitive-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7px;
        }

        .cognitive-table th,
        .cognitive-table td {
            border: 1px solid #000;
            padding: 1px 2px;
            text-align: center;
            vertical-align: middle;
            height: 14px;
        }

        .cognitive-table th {
            background: #5b9bd5;
            color: white;
            font-weight: bold;
            font-size: 6.5px;
            line-height: 1.1;
        }

        .cognitive-table .subject-name {
            text-align: left;
            padding-left: 3px;
            font-size: 7px;
        }

        .cognitive-table .header-main {
            background: #5b9bd5;
            color: white;
            font-size: 7px;
        }

        .cognitive-table .subjects-header {
            background: #e7e6e6;
            color: black;
            text-align: left;
            padding-left: 5px;
            font-weight: bold;
        }

        /* Side Boxes - EXACT MATCH */
        .side-box {
            border: 1px solid #000;
            font-size: 7.5px;
        }

        .side-box-header {
            background: #5b9bd5;
            color: white;
            padding: 3px;
            text-align: center;
            font-weight: bold;
            font-size: 8px;
        }

        .side-box-content {
            padding: 4px 6px;
        }

        .side-box-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            line-height: 1.3;
        }

        .side-box-row span:first-child {
            flex: 1;
        }

        .side-box-row span:last-child {
            font-weight: bold;
            text-align: right;
        }

        /* Bottom Section */
        .bottom-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 8px;
        }

        .summary-box {
            border: 1px solid #000;
            padding: 6px;
            font-size: 7.5px;
        }

        .summary-box h4 {
            text-align: center;
            font-size: 8.5px;
            margin-bottom: 5px;
            text-decoration: underline;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        .summary-divider {
            border-top: 1px solid #000;
            margin: 4px 0;
        }

        .grading-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 7px;
        }

        .grading-table td {
            border: 1px solid #000;
            padding: 2px;
            text-align: center;
        }

        .grading-indices-text {
            font-size: 6.5px;
            line-height: 1.4;
            margin-bottom: 4px;
        }

        /* Remarks Section */
        .remarks-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
            margin-bottom: 8px;
        }

        .remarks-table td {
            border: 1px solid #000;
            padding: 5px;
        }

        .remarks-table .label-cell {
            width: 130px;
            font-weight: bold;
            background: #f5f5f5;
        }

        /* Signatures */
        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 15px;
            font-size: 8px;
        }

        .signature-block {
            text-align: center;
        }

        .signature-name {
            font-weight: bold;
            margin-bottom: 25px;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            margin-bottom: 3px;
        }

        .copyright-text {
            text-align: center;
            font-size: 6px;
            margin-top: 4px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .tabs, .tab-content.admin-panel {
                display: none !important;
            }
            .tab-content.result-preview {
                display: block !important;
            }
            .result-sheet {
                box-shadow: none;
                margin: 0;
                padding: 8mm;
            }
        }

        .print-btn {
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin: 20px auto;
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="tabs">
            <button class="tab active" onclick="switchTab('admin')">Admin Panel</button>
            <button class="tab" onclick="switchTab('preview')">Result Preview</button>
        </div>

        <!-- Admin Panel -->
        <div class="tab-content admin-panel active">
            <h2 style="margin-bottom: 20px; color: #2c5aa0;">School Result Sheet Generator</h2>
            
            <form id="resultForm">
                <!-- School Information -->
                <div class="form-section">
                    <h3>School Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>School Name</label>
                            <input type="text" id="schoolName" value="RYHAN ACADEMY, ALKALERI" required>
                        </div>
                        <div class="form-group">
                            <label>School Address</label>
                            <input type="text" id="schoolAddress" value="ALONG G.O.A.C STREET, ALKALERI, BAUCHI STATE">
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" id="schoolPhone" value="09068393639">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" id="schoolEmail" value="alryhanacademy@gmail.com">
                        </div>
                        <div class="form-group">
                            <label>School Motto</label>
                            <input type="text" id="schoolMotto" value="MOTTO: Excellence in learning">
                        </div>
                    </div>
                </div>

                <!-- Student Information -->
                <div class="form-section">
                    <h3>Student Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Student Name</label>
                            <input type="text" id="studentName" value="JAMILA ABBAS LAWAN" required>
                        </div>
                        <div class="form-group">
                            <label>Class</label>
                            <input type="text" id="studentClass" value="NURSERY 2">
                        </div>
                        <div class="form-group">
                            <label>Session</label>
                            <input type="text" id="session" value="2024-2025">
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select id="gender">
                                <option value="MALE">MALE</option>
                                <option value="FEMALE" selected>FEMALE</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Sport</label>
                            <input type="text" id="sport" value="VOLLEY BALL">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <input type="text" id="status" value="REGULAR">
                        </div>
                        <div class="form-group">
                            <label>Position</label>
                            <input type="text" id="position" value="10th Of 54">
                        </div>
                    </div>
                </div>

                <!-- Term Information -->
                <div class="form-section">
                    <h3>Term Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Term Title</label>
                            <input type="text" id="termTitle" value="THIRD TERM PERFORMANCE REPORT">
                        </div>
                        <div class="form-group">
                            <label>Term Begins</label>
                            <input type="date" id="termBegins" value="2025-09-16">
                        </div>
                        <div class="form-group">
                            <label>Term Ends</label>
                            <input type="date" id="termEnds" value="2025-12-15">
                        </div>
                        <div class="form-group">
                            <label>Next Term Begins</label>
                            <input type="date" id="nextTermBegins" value="2025-09-08">
                        </div>
                    </div>
                </div>

                <!-- Attendance -->
                <div class="form-section">
                    <h3>Attendance Summary</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Total School Opens</label>
                            <input type="number" id="schoolOpens" value="188">
                        </div>
                        <div class="form-group">
                            <label>No of Times Present</label>
                            <input type="number" id="timesPresent" value="185">
                        </div>
                        <div class="form-group">
                            <label>No of Times Absent</label>
                            <input type="number" id="timesAbsent" value="3">
                        </div>
                    </div>
                </div>

                <!-- Subjects -->
                <div class="form-section">
                    <h3>Cognitive Domain - Subjects</h3>
                    <div id="subjectsContainer">
                        <!-- Subject headers -->
                        <div class="subject-row" style="font-weight: bold; font-size: 11px;">
                            <div>Subject</div>
                            <div>CA</div>
                            <div>Exam</div>
                            <div>Total</div>
                            <div>Grade</div>
                            <div>1st Term</div>
                            <div>Remark</div>
                            <div>Class Avg</div>
                            <div>Class High</div>
                            <div>Class Low</div>
                        </div>
                    </div>
                    <button type="button" class="add-subject-btn" onclick="addSubject()">+ Add Subject</button>
                </div>

                <!-- Affective Domain -->
                <div class="form-section">
                    <h3>Affective Domain</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Attentiveness (1-5)</label>
                            <input type="number" id="attentiveness" min="1" max="5" value="5">
                        </div>
                        <div class="form-group">
                            <label>Neatness (1-5)</label>
                            <input type="number" id="neatness" min="1" max="5" value="4">
                        </div>
                        <div class="form-group">
                            <label>Honesty (1-5)</label>
                            <input type="number" id="honesty" min="1" max="5" value="3">
                        </div>
                        <div class="form-group">
                            <label>Punctuality (1-5)</label>
                            <input type="number" id="punctuality" min="1" max="5" value="4">
                        </div>
                        <div class="form-group">
                            <label>Self Control/Calmness (1-5)</label>
                            <input type="number" id="selfControl" min="1" max="5" value="3">
                        </div>
                        <div class="form-group">
                            <label>Politeness (1-5)</label>
                            <input type="number" id="politeness" min="1" max="5" value="4">
                        </div>
                        <div class="form-group">
                            <label>Relationship With Others (1-5)</label>
                            <input type="number" id="relationship" min="1" max="5" value="5">
                        </div>
                        <div class="form-group">
                            <label>Sense Of Responsibility (1-5)</label>
                            <input type="number" id="responsibility" min="1" max="5" value="5">
                        </div>
                    </div>
                </div>

                <!-- Psychomotor Domain -->
                <div class="form-section">
                    <h3>Psychomotor Domain</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Handling Of Tools (1-5)</label>
                            <input type="number" id="handlingTools" min="1" max="5" value="4">
                        </div>
                        <div class="form-group">
                            <label>Drawing/Painting (1-5)</label>
                            <input type="number" id="drawing" min="1" max="5" value="3">
                        </div>
                        <div class="form-group">
                            <label>Handwriting (1-5)</label>
                            <input type="number" id="handwriting" min="1" max="5" value="3">
                        </div>
                        <div class="form-group">
                            <label>Public Speaking (1-5)</label>
                            <input type="number" id="publicSpeaking" min="1" max="5" value="4">
                        </div>
                        <div class="form-group">
                            <label>Musical Fluency (1-5)</label>
                            <input type="number" id="musicalFluency" min="1" max="5" value="3">
                        </div>
                        <div class="form-group">
                            <label>Sports & Games (1-5)</label>
                            <input type="number" id="sportsGames" min="1" max="5" value="3">
                        </div>
                    </div>
                </div>

                <!-- Remarks -->
                <div class="form-section">
                    <h3>Remarks</h3>
                    <div class="form-group">
                        <label>Class Teacher's Remark</label>
                        <textarea id="teacherRemark" rows="2">Relates well to classmates and is appreciative of different perspectives and experiences.</textarea>
                    </div>
                    <div class="form-group">
                        <label>Principal's Remark</label>
                        <textarea id="principalRemark" rows="2">A GOOD RESULT, KEEP PUSHING, YOU CAN ACHIEVE EVEN MORE</textarea>
                    </div>
                    <div class="form-group">
                        <label>Class Teacher Name</label>
                        <input type="text" id="teacherName" value="HABIBA ILYASU MAZAMANI">
                    </div>
                    <div class="form-group">
                        <label>Principal Name</label>
                        <input type="text" id="principalName" value="SALAU ISAH SAMATA">
                    </div>
                </div>

                <button type="button" class="generate-btn" onclick="generateResult()">Generate Result Sheet</button>
            </form>
        </div>

        <!-- Result Preview -->
        <div class="tab-content result-preview" id="resultPreview">
            <button class="print-btn" onclick="window.print()">Print Result Sheet</button>
            <div class="result-sheet" id="resultSheet">
                <!-- Result content will be generated here -->
            </div>
        </div>
    </div>

    <script>
        // Sample subjects data
        const defaultSubjects = [
            {name: 'LITERACY', ca: 20, exam: 80, total: 100, grade: 'A', firstTerm: '30th', remark: 'EXCELLENT', classAvg: '73.8', classHigh: 88, classLow: 30},
            {name: 'NUMERACY', ca: 25, exam: 60, total: 85, grade: 'A', firstTerm: '3rd', remark: 'EXCELLENT', classAvg: '60.8', classHigh: 88, classLow: 30},
            {name: 'PHONETICS', ca: '', exam: '', total: '', grade: '', firstTerm: '', remark: '', classAvg: '', classHigh: '', classLow: ''},
            {name: 'SOCIAL STUDIES', ca: 30, exam: 35, total: 65, grade: 'C', firstTerm: '32nd', remark: 'CREDIT', classAvg: '56.3', classHigh: 85, classLow: 30},
            {name: 'HEALTH HABITS', ca: 30, exam: 30, total: 60, grade: 'C', firstTerm: '1st', remark: 'CREDIT', classAvg: '50.2', classHigh: 60, classLow: 30},
            {name: 'BASIC SCI & TECH', ca: 30, exam: 30, total: 60, grade: 'C', firstTerm: 'Nil', remark: 'CREDIT', classAvg: '50.9', classHigh: 80, classLow: 30},
            {name: 'HAND WRITING', ca: 30, exam: 60, total: 90, grade: 'A', firstTerm: '2nd', remark: 'EXCELLENT', classAvg: '41.6', classHigh: 85, classLow: 30},
            {name: 'COVING', ca: 20, exam: 60, total: 80, grade: 'A', firstTerm: '4th', remark: 'EXCELLENT', classAvg: '46.2', classHigh: 85, classLow: 30},
            {name: 'COLOURENCING', ca: 25, exam: 50, total: 75, grade: 'A', firstTerm: 'Nill', remark: 'EXCELLENT', classAvg: '50.7', classHigh: 85, classLow: 30}
        ];

        // Initialize subjects
        window.onload = function() {
            defaultSubjects.forEach(subject => {
                addSubjectWithData(subject);
            });
        };

        function switchTab(tab) {
            const tabs = document.querySelectorAll('.tab');
            const contents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));
            
            if (tab === 'admin') {
                tabs[0].classList.add('active');
                contents[0].classList.add('active');
            } else {
                tabs[1].classList.add('active');
                contents[1].classList.add('active');
            }
        }

        let subjectCount = 0;

        function addSubjectWithData(data = {}) {
            const container = document.getElementById('subjectsContainer');
            const row = document.createElement('div');
            row.className = 'subject-row';
            row.innerHTML = `
                <input type="text" placeholder="Subject Name" value="${data.name || ''}" data-field="name">
                <input type="number" placeholder="CA" value="${data.ca || ''}" data-field="ca">
                <input type="number" placeholder="Exam" value="${data.exam || ''}" data-field="exam">
                <input type="number" placeholder="Total" value="${data.total || ''}" data-field="total">
                <input type="text" placeholder="Grade" value="${data.grade || ''}" data-field="grade">
                <input type="text" placeholder="1st Term" value="${data.firstTerm || ''}" data-field="firstTerm">
                <input type="text" placeholder="Remark" value="${data.remark || ''}" data-field="remark">
                <input type="text" placeholder="Class Avg" value="${data.classAvg || ''}" data-field="classAvg">
                <input type="number" placeholder="High" value="${data.classHigh || ''}" data-field="classHigh">
                <input type="number" placeholder="Low" value="${data.classLow || ''}" data-field="classLow">
            `;
            container.appendChild(row);
            subjectCount++;
        }

        function addSubject() {
            addSubjectWithData();
        }

        function generateResult() {
            // Collect all form data
            const formData = {
                schoolName: document.getElementById('schoolName').value,
                schoolAddress: document.getElementById('schoolAddress').value,
                schoolPhone: document.getElementById('schoolPhone').value,
                schoolEmail: document.getElementById('schoolEmail').value,
                schoolMotto: document.getElementById('schoolMotto').value,
                studentName: document.getElementById('studentName').value,
                studentClass: document.getElementById('studentClass').value,
                session: document.getElementById('session').value,
                gender: document.getElementById('gender').value,
                sport: document.getElementById('sport').value,
                status: document.getElementById('status').value,
                position: document.getElementById('position').value,
                termTitle: document.getElementById('termTitle').value,
                termBegins: document.getElementById('termBegins').value,
                termEnds: document.getElementById('termEnds').value,
                nextTermBegins: document.getElementById('nextTermBegins').value,
                schoolOpens: document.getElementById('schoolOpens').value,
                timesPresent: document.getElementById('timesPresent').value,
                timesAbsent: document.getElementById('timesAbsent').value,
                teacherRemark: document.getElementById('teacherRemark').value,
                principalRemark: document.getElementById('principalRemark').value,
                teacherName: document.getElementById('teacherName').value,
                principalName: document.getElementById('principalName').value,
                affective: {
                    attentiveness: document.getElementById('attentiveness').value,
                    neatness: document.getElementById('neatness').value,
                    honesty: document.getElementById('honesty').value,
                    punctuality: document.getElementById('punctuality').value,
                    selfControl: document.getElementById('selfControl').value,
                    politeness: document.getElementById('politeness').value,
                    relationship: document.getElementById('relationship').value,
                    responsibility: document.getElementById('responsibility').value
                },
                psychomotor: {
                    handlingTools: document.getElementById('handlingTools').value,
                    drawing: document.getElementById('drawing').value,
                    handwriting: document.getElementById('handwriting').value,
                    publicSpeaking: document.getElementById('publicSpeaking').value,
                    musicalFluency: document.getElementById('musicalFluency').value,
                    sportsGames: document.getElementById('sportsGames').value
                }
            };

            // Collect subjects
            const subjectRows = document.querySelectorAll('#subjectsContainer .subject-row:not(:first-child)');
            const subjects = [];
            subjectRows.forEach(row => {
                const inputs = row.querySelectorAll('input');
                const subject = {
                    name: inputs[0].value,
                    ca: inputs[1].value,
                    exam: inputs[2].value,
                    total: inputs[3].value,
                    grade: inputs[4].value,
                    firstTerm: inputs[5].value,
                    remark: inputs[6].value,
                    classAvg: inputs[7].value,
                    classHigh: inputs[8].value,
                    classLow: inputs[9].value
                };
                if (subject.name) subjects.push(subject);
            });

            // Calculate summary
            const totalSubjects = subjects.filter(s => s.total > 0).length;
            const totalObtained = subjects.reduce((sum, s) => sum + (parseFloat(s.total) || 0), 0);
            const totalObtainable = subjects.filter(s => s.total > 0).length * 100;
            const percentage = totalObtainable > 0 ? ((totalObtained / totalObtainable) * 100).toFixed(1) : 0;
            const average = totalSubjects > 0 ? (totalObtained / totalSubjects).toFixed(1) : 0;

            // Fill empty rows to make minimum 15 rows
            const minRows = 21;
            const emptyRowsNeeded = Math.max(0, minRows - subjects.length);
            
            // Generate result HTML - EXACT MATCH TO ORIGINAL<path d="M50 25 L50 55 M35 55 L50 70 L65 55" stroke="white" stroke-width="4" fill="none"/>
            const resultHTML = `
                <div class="header">
                    <div class="logo">
                        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="48" fill="#2c5aa0" stroke="#1a3a5a" stroke-width="2"/>
                            <text x="50" y="50" font-size="12" fill="white" text-anchor="middle" font-weight="bold">LOGO HERE</text>
                        </svg>
                    </div>
                    <div class="school-info">
                        <div class="school-name">${formData.schoolName}</div>
                        <div class="school-address">ADDRESS: ${formData.schoolAddress}</div>
                        <div class="school-contact">
                            <strong>TEL:</strong> ${formData.schoolPhone} 
                            <strong>E-mail:</strong> ${formData.schoolEmail}
                        </div>
                        <div class="school-motto">${formData.schoolMotto}</div>
                    </div>
                    <div class="photo-box"></div>
                </div>

                <div class="report-title">${formData.termTitle}</div>

                <div class="student-info">
                    <div class="student-info-item"><strong>NAME:</strong> ${formData.studentName}</div>
                    <div class="student-info-item"><strong>CLASS:</strong> ${formData.studentClass}</div>
                    <div class="student-info-item"><strong>SESSION:</strong> ${formData.session}</div>
                    <div class="student-info-item"><strong>REG:</strong></div>
                    <div class="student-info-item"><strong>SEX:</strong> ${formData.gender}</div>
                    <div class="student-info-item"><strong>POSITION:</strong> ${formData.position}</div>
                    <div class="student-info-item"><strong>GENDER:</strong> ${formData.gender}</div>
                    <div class="student-info-item"><strong>SPORT:</strong> ${formData.sport}</div>
                    <div class="student-info-item"><strong>STATUS:</strong> ${formData.status}</div>
                </div>

                <div class="main-content">
                    <div class="left-section">
                        <table class="cognitive-table">
                            <thead>
                                <tr>
                                    <th rowspan="3" class="header-main">COGNITIVE<br>DOMAIN</th>
                                    <th colspan="3" class="header-main">C.A</th>
                                    <th rowspan="2" class="header-main">EXAM<br>100</th>
                                    <th rowspan="2" class="header-main">TOTAL<br>(100)</th>
                                    <th rowspan="2" class="header-main">GRADE</th>
                                    <th rowspan="2" class="header-main">1st TERM<br>POSITION</th>
                                    <th rowspan="2" class="header-main">REMARK</th>
                                    <th colspan="3" class="header-main">CLASS PERFORMANCE</th>
                                </tr>
                                <tr>
                                    <th class="header-main">C.A<br>40</th>
                                    <th class="header-main">C.A<br>60</th>
                                    <th class="header-main">TOTAL<br>100</th>
                                    <th class="header-main">CLASS<br>AVG</th>
                                    <th class="header-main">CLASS<br>HIGHEST</th>
                                    <th class="header-main">CLASS<br>LOWEST</th>
                                </tr>
                                <tr>
                                    <th colspan="12" class="subjects-header">SUBJECTS</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${subjects.map(subject => `
                                    <tr>
                                        <td class="subject-name">${subject.name}</td>
                                        <td>${subject.ca || ''}</td>
                                        <td></td>
                                        <td></td>
                                        <td>${subject.exam || ''}</td>
                                        <td>${subject.total || ''}</td>
                                        <td>${subject.grade || ''}</td>
                                        <td>${subject.firstTerm || ''}</td>
                                        <td>${subject.remark || ''}</td>
                                        <td>${subject.classAvg || ''}</td>
                                        <td>${subject.classHigh || ''}</td>
                                        <td>${subject.classLow || ''}</td>
                                    </tr>
                                `).join('')}
                                ${Array(emptyRowsNeeded).fill().map(() => `
                                    <tr>
                                        <td class="subject-name">&nbsp;</td>
                                        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>

                    <div class="right-section">
                        <!-- Term Box -->
                        <div class="side-box">
                            <div class="side-box-header">TERM</div>
                            <div class="side-box-content">
                                <div class="side-box-row">
                                    <span>Term Begin</span>
                                    <span>${new Date(formData.termBegins).toLocaleDateString('en-GB', {day: 'numeric', month: 'numeric', year: 'numeric'})}</span>
                                </div>
                                <div class="side-box-row">
                                    <span>Term End</span>
                                    <span>${new Date(formData.termEnds).toLocaleDateString('en-GB', {day: 'numeric', month: 'numeric', year: 'numeric'})}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Box -->
                        <div class="side-box">
                            <div class="side-box-header">ATTENDANCE SUMMARY</div>
                            <div class="side-box-content">
                                <div class="side-box-row">
                                    <span>Total School Opens</span>
                                    <span>${formData.schoolOpens}</span>
                                </div>
                                <div class="side-box-row">
                                    <span>No of Times Present</span>
                                    <span>${formData.timesPresent}</span>
                                </div>
                                <div class="side-box-row">
                                    <span>No of Times Absent</span>
                                    <span>${formData.timesAbsent}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Affective Domain Box -->
                        <div class="side-box">
                            <div class="side-box-header">AFFECTIVE DOMAIN</div>
                            <div class="side-box-content">
                                <div class="side-box-row"><span>Attentiveness</span><span>${formData.affective.attentiveness}</span></div>
                                <div class="side-box-row"><span>Neatness</span><span>${formData.affective.neatness}</span></div>
                                <div class="side-box-row"><span>Honesty</span><span>${formData.affective.honesty}</span></div>
                                <div class="side-box-row"><span>Punctuality</span><span>${formData.affective.punctuality}</span></div>
                                <div class="side-box-row"><span>Self Control/Calmness</span><span>${formData.affective.selfControl}</span></div>
                                <div class="side-box-row"><span>Politeness</span><span>${formData.affective.politeness}</span></div>
                                <div class="side-box-row"><span>Sense Of Responsibility</span><span>${formData.affective.responsibility}</span></div>
                                <div class="side-box-row"><span>Relationship With Others</span><span>${formData.affective.relationship}</span></div>
                            </div>
                        </div>

                        <!-- Psychomotor Domain Box -->
                        <div class="side-box">
                            <div class="side-box-header">PSYCHOMOTOR DOMAIN</div>
                            <div class="side-box-content">
                                <div class="side-box-row"><span>Handling Of Tools</span><span>${formData.psychomotor.handlingTools}</span></div>
                                <div class="side-box-row"><span>Drawing/ Painting</span><span>${formData.psychomotor.drawing}</span></div>
                                <div class="side-box-row"><span>Handwriting</span><span>${formData.psychomotor.handwriting}</span></div>
                                <div class="side-box-row"><span>Public Speaking</span><span>${formData.psychomotor.publicSpeaking}</span></div>
                                <div class="side-box-row"><span>Musical Fluency</span><span>${formData.psychomotor.musicalFluency}</span></div>
                                <div class="side-box-row"><span>Sports & Games</span><span>${formData.psychomotor.sportsGames}</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bottom-section">
                    <div class="summary-box">
                        <h4>FIRST TERM PERFORMANCE SUMMARY</h4>
                        <div class="summary-row"><span>Total Subjects Offered:</span><span>${totalSubjects}</span></div>
                        <div class="summary-row"><span>Total Obtained:</span><span>${totalObtained}</span></div>
                        <div class="summary-row"><span>Total Obtainable:</span><span>${totalObtainable}</span></div>
                        <div class="summary-row"><span>Percentage (%):</span><span>${percentage}%</span></div>
                        <div class="summary-divider"></div>
                        <div class="summary-row"><strong>Total Obtained Average:</strong><strong>${average}</strong></div>
                        <div class="summary-row"><strong>Total Subjects Offered:</strong><strong>${totalSubjects}</strong></div>
                        <div class="summary-divider"></div>
                        <div class="summary-row"><strong>CUMULATIVE AVERAGE:</strong><strong>${average} / C</strong></div>
                        <div class="copyright-text">RYHAN ACADEMY, ALKALERI © 2025</div>
                    </div>

                    <div class="summary-box">
                        <h4>Grading Indices</h4>
                        <div class="grading-indices-text">
                            A - Maintains an Excellent degree of<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Observable Characteristics<br>
                            B - Maintains a High level of Obs traits<br>
                            C - Acceptable level of Observable Char<br>
                            D - Shows Minimal regard for Obs traits<br>
                            E - Has No regard for Observable Charact
                        </div>
                        <table class="grading-table">
                            <tr><td><strong>A</strong></td><td>100 - 70</td><td>EXCELLENT</td></tr>
                            <tr><td><strong>B</strong></td><td>69 - 60</td><td>VERY GOOD</td></tr>
                            <tr><td><strong>C</strong></td><td>59 - 50</td><td>CREDIT</td></tr>
                            <tr><td><strong>D</strong></td><td>49 - 45</td><td>PASS</td></tr>
                            <tr><td><strong>E</strong></td><td>44 - 40</td><td>FAIR</td></tr>
                            <tr><td><strong>F</strong></td><td>39 - 0</td><td>FAIL</td></tr>
                        </table>
                    </div>
                </div>

                <table class="remarks-table">
                    <tr>
                        <td class="label-cell">Class Teacher's Remark</td>
                        <td>${formData.teacherRemark}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Principal's Remark</td>
                        <td>${formData.principalRemark}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Next Term Begins:</td>
                        <td>${new Date(formData.nextTermBegins).toLocaleDateString('en-GB', {day: 'numeric', month: 'long', year: 'numeric'})}</td>
                    </tr>
                </table>

                <div class="signatures">
                    <div class="signature-block">
                        <div class="signature-name">${formData.teacherName}</div>
                        <div class="signature-line"></div>
                        <div>Class Teacher</div>
                        <div>Date: ${new Date().toLocaleDateString('en-GB', {day: 'numeric', month: 'numeric', year: 'numeric'})}</div>
                    </div>
                    <div class="signature-block">
                        <div class="signature-name">${formData.principalName}</div>
                        <div class="signature-line"></div>
                        <div>Principal</div>
                        <div>Date: ${new Date().toLocaleDateString('en-GB', {day: 'numeric', month: 'numeric', year: 'numeric'})}</div>
                    </div>
                </div>
            `;

            document.getElementById('resultSheet').innerHTML = resultHTML;
            switchTab('preview');
        }
    </script>
</body>
</html>