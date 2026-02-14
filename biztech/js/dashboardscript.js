
        let currentUser = null;
        let investmentPlans = [];
        let currentPlan = null;
        let paystackPublicKey = '';

        document.addEventListener('DOMContentLoaded', function() {
            checkAuth();
            initializeNavigation();
            loadUserData();
            loadInvestmentPlans();
            loadPaystackKey();
            
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('verify_deposit') === 'true') {
                const reference = urlParams.get('reference');
                if (reference) {
                    verifyPaystackPayment(reference);
                }
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });

        function checkAuth() {
            const user = localStorage.getItem('currentUser');
            if (!user) {
                window.location.href = 'login.html';
                return;
            }
            currentUser = JSON.parse(user);
        }

        function loadPaystackKey() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_paystack_public_key');
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    paystackPublicKey = data.public_key;
                }
            })
            .catch(error => console.error('Error loading Paystack key:', error));
        }

        function initializeNavigation() {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const section = this.dataset.section;
                    switchSection(section);
                    
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    if (window.innerWidth <= 768) {
                        toggleSidebar();
                    }
                });
            });
        }

        function switchSection(section) {
            document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
            document.getElementById(`${section}-section`).classList.add('active');
            
            const titles = {
                'overview': 'Dashboard Overview',
                'deposit': 'Deposit Funds',
                'invest': 'Investment Plans',
                'investments': 'My Investments',
                'withdraw': 'Withdraw Funds',
                'transactions': 'Transaction History'
            };
            document.getElementById('pageTitle').textContent = titles[section];
            
            if (section === 'deposit') {
                updateDepositBalance();
                loadDeposits();
            }
            if (section === 'investments') loadMyInvestments();
            if (section === 'transactions') loadTransactions();
            if (section === 'withdraw') updateWithdrawBalance();
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('mobile-visible');
        }

        function quickDeposit() {
            switchSection('deposit');
            document.querySelector('.nav-link[data-section="deposit"]').classList.add('active');
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.dataset.section !== 'deposit') {
                    link.classList.remove('active');
                }
            });
        }

        function loadUserData() {
            document.getElementById('userName').textContent = currentUser.full_name;
            document.getElementById('userEmail').textContent = currentUser.email;
            document.getElementById('userAvatar').textContent = currentUser.full_name.charAt(0).toUpperCase();
            
            updateDashboardStats();
            loadRecentInvestments();
            processCompletedInvestments();
        }

        function updateDashboardStats() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_user_data');
            formData.append('user_id', currentUser.id);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentUser = data.user;
                    localStorage.setItem('currentUser', JSON.stringify(data.user));
                    
                    document.getElementById('balance').textContent = '₦' + parseFloat(data.user.balance).toFixed(2);
                    document.getElementById('totalInvested').textContent = '₦' + parseFloat(data.user.total_invested || 0).toFixed(2);
                    document.getElementById('totalWithdrawn').textContent = '₦' + parseFloat(data.user.total_withdrawn || 0).toFixed(2);
                }
            })
            .catch(error => console.error('Error loading user data:', error));
        }

        function updateDepositBalance() {
            document.getElementById('depositCurrentBalance').textContent = '₦' + parseFloat(currentUser.balance).toFixed(2);
        }

        document.getElementById('depositForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const amount = parseFloat(document.getElementById('depositAmount').value);
            const submitBtn = document.getElementById('depositBtn');
            
            if (amount < 10) {
                showDepositMessage('Minimum deposit amount is ₦10', 'error');
                return;
            }
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Initializing payment...';
            
            const formData = new URLSearchParams();
            formData.append('action', 'initialize_deposit');
            formData.append('user_id', currentUser.id);
            formData.append('amount', amount);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const handler = PaystackPop.setup({
                        key: paystackPublicKey,
                        email: currentUser.email,
                        amount: amount * 100,
                        ref: data.reference,
                        callback: function(response) {
                            verifyPaystackPayment(response.reference);
                        },
                        onClose: function() {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<svg style="width: 20px; height: 20px; margin-right: 8px; vertical-align: middle;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"/></svg>Deposit with Paystack';
                        }
                    });
                    handler.openIframe();
                } else {
                    showDepositMessage(data.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<svg style="width: 20px; height: 20px; margin-right: 8px; vertical-align: middle;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"/></svg>Deposit with Paystack';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showDepositMessage('An error occurred', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg style="width: 20px; height: 20px; margin-right: 8px; vertical-align: middle;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"/></svg>Deposit with Paystack';
            });
        });

        function verifyPaystackPayment(reference) {
            const formData = new URLSearchParams();
            formData.append('action', 'verify_deposit');
            formData.append('reference', reference);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showDepositMessage('Deposit successful! ₦' + data.amount + ' has been added to your account.', 'success');
                    document.getElementById('depositForm').reset();
                    updateDashboardStats();
                    updateDepositBalance();
                    loadDeposits();
                } else {
                    showDepositMessage(data.message || 'Payment verification failed', 'error');
                }
                
                const submitBtn = document.getElementById('depositBtn');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg style="width: 20px; height: 20px; margin-right: 8px; vertical-align: middle;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"/></svg>Deposit with Paystack';
            })
            .catch(error => {
                console.error('Error:', error);
                showDepositMessage('Verification error occurred', 'error');
            });
        }

        function loadDeposits() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_deposits');
            formData.append('user_id', currentUser.id);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayDeposits(data.deposits);
                }
            })
            .catch(error => console.error('Error loading deposits:', error));
        }

        function displayDeposits(deposits) {
            const container = document.getElementById('depositsList');
            
            if (deposits.length === 0) {
                container.innerHTML = '<div class="empty-state">No deposits yet</div>';
                return;
            }
            
            let html = '<div class="table-container"><table><thead><tr><th>Date</th><th>Amount</th><th>Status</th><th>Payment Method</th><th>Reference</th></tr></thead><tbody>';
            
            deposits.forEach(dep => {
                const date = new Date(dep.created_at).toLocaleString();
                const statusClass = `status-${dep.status}`;
                
                html += `
                    <tr>
                        <td>${date}</td>
                        <td>₦${parseFloat(dep.amount).toFixed(2)}</td>
                        <td><span class="status-badge ${statusClass}">${dep.status}</span></td>
                        <td>${dep.payment_channel || dep.payment_method}</td>
                        <td><small>${dep.transaction_reference}</small></td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
        }

        function showDepositMessage(message, type) {
            const messageDiv = document.getElementById('depositMessage');
            messageDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 5000);
        }

        function processCompletedInvestments() {
            const formData = new URLSearchParams();
            formData.append('action', 'process_completed_investments');
            formData.append('user_id', currentUser.id);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.processed > 0) {
                    updateDashboardStats();
                    showNotification('Success', `${data.processed} investment(s) have matured and been credited to your account!`, 'success');
                }
            })
            .catch(error => console.error('Error processing investments:', error));
        }

        function loadRecentInvestments() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_investments');
            formData.append('user_id', currentUser.id);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const activeCount = data.investments.filter(inv => inv.status === 'active').length;
                    document.getElementById('activeInvestments').textContent = activeCount;
                    
                    displayRecentInvestments(data.investments.slice(0, 5));
                }
            })
            .catch(error => console.error('Error loading investments:', error));
        }

        function displayRecentInvestments(investments) {
            const container = document.getElementById('recentInvestments');
            
            if (investments.length === 0) {
                container.innerHTML = '<div class="empty-state">No investments yet. Start investing to grow your wealth!</div>';
                return;
            }
            
            let html = '<div class="table-container"><table><thead><tr><th>Plan</th><th>Amount</th><th>ROI</th><th>Status</th><th>End Date</th></tr></thead><tbody>';
            
            investments.forEach(inv => {
                const statusClass = inv.status === 'active' ? 'status-active' : 'status-completed';
                const endDate = new Date(inv.end_date).toLocaleDateString();
                html += `
                    <tr>
                        <td>${inv.plan_name}</td>
                        <td>₦${parseFloat(inv.amount).toFixed(2)}</td>
                        <td>₦${parseFloat(inv.roi_amount).toFixed(2)}</td>
                        <td><span class="status-badge ${statusClass}">${inv.status}</span></td>
                        <td>${endDate}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
        }

        function loadInvestmentPlans() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_plans');
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    investmentPlans = data.plans;
                    displayInvestmentPlans(data.plans);
                }
            })
            .catch(error => console.error('Error loading plans:', error));
        }

        function displayInvestmentPlans(plans) {
            const container = document.getElementById('investmentPlans');
            
            if (plans.length === 0) {
                container.innerHTML = '<div class="empty-state">No investment plans available at the moment.</div>';
                return;
            }
            
            let html = '<div class="plans-grid">';
            plans.forEach(plan => {
                html += `
                    <div class="plan-card">
                        <div class="plan-name">${plan.plan_name}</div>
                        <div class="plan-roi">${plan.roi_percentage}% ROI</div>
                        <div class="plan-details">
                            <strong>Investment Range:</strong><br>
                            ₦${parseFloat(plan.min_amount).toFixed(2)} - ₦${parseFloat(plan.max_amount).toFixed(2)}<br><br>
                            ${plan.description || 'Grow your wealth with this investment plan'}
                        </div>
                        <button class="invest-btn" onclick="openInvestModal(${plan.id})">Invest Now</button>
                    </div>
                `;
            });
            html += '</div>';
            
            container.innerHTML = html;
        }

        function openInvestModal(planId) {
            currentPlan = investmentPlans.find(p => p.id == planId);
            if (!currentPlan) return;
            
            document.getElementById('selectedPlanId').value = currentPlan.id;
            document.getElementById('selectedPlanName').textContent = currentPlan.plan_name;
            document.getElementById('selectedPlanROI').textContent = currentPlan.roi_percentage + '% ROI';
            document.getElementById('investAmountRange').textContent = `Range: ₦${parseFloat(currentPlan.min_amount).toFixed(2)} - ₦${parseFloat(currentPlan.max_amount).toFixed(2)}`;
            document.getElementById('investAmount').min = currentPlan.min_amount;
            document.getElementById('investAmount').max = currentPlan.max_amount;
            document.getElementById('investAmount').value = currentPlan.min_amount;
            document.getElementById('investDuration').value = 30;
            
            calculateReturn();
            
            document.getElementById('investModal').classList.add('active');
        }

        function closeInvestModal() {
            document.getElementById('investModal').classList.remove('active');
            document.getElementById('investForm').reset();
            document.getElementById('investModalMessage').innerHTML = '';
        }

        document.getElementById('investAmount')?.addEventListener('input', calculateReturn);
        document.getElementById('investDuration')?.addEventListener('input', calculateReturn);

        function calculateReturn() {
            const amount = parseFloat(document.getElementById('investAmount').value) || 0;
            const roi = (amount * currentPlan.roi_percentage) / 100;
            const total = amount + roi;
            document.getElementById('expectedReturn').textContent = '₦' + total.toFixed(2) + ' (Principal + ROI)';
        }

        document.getElementById('investForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const amount = parseFloat(document.getElementById('investAmount').value);
            const duration = parseInt(document.getElementById('investDuration').value);
            const planId = document.getElementById('selectedPlanId').value;
            const submitBtn = document.getElementById('investSubmitBtn');
            
            if (amount < currentPlan.min_amount || amount > currentPlan.max_amount) {
                showModalMessage('Amount must be within plan range', 'error');
                return;
            }
            
            if (amount > currentUser.balance) {
                showModalMessage('Insufficient balance. Please deposit funds first.', 'error');
                return;
            }
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
            
            const formData = new URLSearchParams();
            formData.append('action', 'create_investment');
            formData.append('user_id', currentUser.id);
            formData.append('plan_id', planId);
            formData.append('amount', amount);
            formData.append('duration', duration);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showModalMessage('Investment created successfully!', 'success');
                    updateDashboardStats();
                    loadRecentInvestments();
                    
                    setTimeout(() => {
                        closeInvestModal();
                        switchSection('investments');
                    }, 2000);
                } else {
                    showModalMessage(data.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Confirm Investment';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showModalMessage('An error occurred', 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Confirm Investment';
            });
        });

        function loadMyInvestments() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_investments');
            formData.append('user_id', currentUser.id);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayMyInvestments(data.investments);
                }
            })
            .catch(error => console.error('Error loading investments:', error));
        }

        function displayMyInvestments(investments) {
            const container = document.getElementById('myInvestmentsList');
            
            if (investments.length === 0) {
                container.innerHTML = '<div class="empty-state"><svg fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/></svg><h3>No Investments Yet</h3><p>Start investing to see your investments here</p></div>';
                return;
            }
            
            let html = '<div class="table-container"><table><thead><tr><th>Plan</th><th>Amount</th><th>ROI Amount</th><th>Duration</th><th>Status</th><th>Start Date</th><th>End Date</th></tr></thead><tbody>';
            
            investments.forEach(inv => {
                const statusClass = inv.status === 'active' ? 'status-active' : 'status-completed';
                const startDate = new Date(inv.created_at).toLocaleDateString();
                const endDate = new Date(inv.end_date).toLocaleDateString();
                
                html += `
                    <tr>
                        <td><strong>${inv.plan_name}</strong></td>
                        <td>₦${parseFloat(inv.amount).toFixed(2)}</td>
                        <td>₦${parseFloat(inv.roi_amount).toFixed(2)}</td>
                        <td>${inv.duration_days} days</td>
                        <td><span class="status-badge ${statusClass}">${inv.status}</span></td>
                        <td>${startDate}</td>
                        <td>${endDate}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
        }

        function updateWithdrawBalance() {
            document.getElementById('withdrawBalance').textContent = '₦' + parseFloat(currentUser.balance).toFixed(2);
        }

        document.getElementById('withdrawForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const amount = parseFloat(document.getElementById('withdrawAmount').value);
            const method = document.getElementById('withdrawMethod').value;
            const details = document.getElementById('withdrawDetails').value;
            const submitBtn = document.getElementById('withdrawBtn');
            
            if (amount < 10) {
                showWithdrawMessage('Minimum withdrawal amount is ₦10', 'error');
                return;
            }
            
            if (amount > currentUser.balance) {
                showWithdrawMessage('Insufficient balance', 'error');
                return;
            }
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
            
            const formData = new URLSearchParams();
            formData.append('action', 'create_withdrawal');
            formData.append('user_id', currentUser.id);
            formData.append('amount', amount);
            formData.append('method', method);
            formData.append('details', details);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showWithdrawMessage('Withdrawal request submitted successfully! Your request will be processed within 24-48 hours.', 'success');
                    document.getElementById('withdrawForm').reset();
                    updateDashboardStats();
                } else {
                    showWithdrawMessage(data.message, 'error');
                }
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Withdrawal Request';
            })
            .catch(error => {
                console.error('Error:', error);
                showWithdrawMessage('An error occurred', 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Withdrawal Request';
            });
        });

        function loadTransactions() {
            const formData = new URLSearchParams();
            formData.append('action', 'get_transactions');
            formData.append('user_id', currentUser.id);
            
            fetch('include/process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayTransactions(data.transactions);
                }
            })
            .catch(error => console.error('Error loading transactions:', error));
        }

        function displayTransactions(transactions) {
            const container = document.getElementById('transactionsList');
            
            if (transactions.length === 0) {
                container.innerHTML = '<div class="empty-state"><svg fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/></svg><h3>No Transactions Yet</h3><p>Your transaction history will appear here</p></div>';
                return;
            }
            
            let html = '<div class="table-container"><table><thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Balance After</th><th>Description</th></tr></thead><tbody>';
            
            transactions.forEach(trans => {
                const date = new Date(trans.created_at).toLocaleString();
                const typeColors = {
                    'investment': 'status-pending',
                    'withdrawal': 'status-pending',
                    'roi_credit': 'status-active',
                    'deposit': 'status-successful'
                };
                
                html += `
                    <tr>
                        <td>${date}</td>
                        <td><span class="status-badge ${typeColors[trans.transaction_type] || 'status-pending'}">${trans.transaction_type}</span></td>
                        <td>₦${parseFloat(trans.amount).toFixed(2)}</td>
                        <td>₦${parseFloat(trans.balance_after).toFixed(2)}</td>
                        <td>${trans.description}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
        }

        function showModalMessage(message, type) {
            const messageDiv = document.getElementById('investModalMessage');
            messageDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 5000);
        }

        function showWithdrawMessage(message, type) {
            const messageDiv = document.getElementById('withdrawMessage');
            messageDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 5000);
        }

        // Show notification
        function showNotification(title, message, type) {
            if (Notification.permission === 'granted') {
                new Notification(title, { body: message });
            }
        }

        // Request notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('currentUser');
                localStorage.clear();
                window.location.href = 'index.html';
            }
        }

        // Auto refresh data every 30 seconds
        setInterval(() => {
            updateDashboardStats();
            if (document.getElementById('overview-section').classList.contains('active')) {
                loadRecentInvestments();
            }
        }, 30000);