function escapeText(str) {
    if (str === null || str === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(str);
    return div.innerHTML;
}

function setFieldError(inputEl, errorId, message) {
    const errEl = document.getElementById(errorId);
    if (message) {
        if (inputEl) inputEl.classList.add('is-invalid');
        if (errEl) errEl.textContent = message;
        return false;
    } else {
        if (inputEl) inputEl.classList.remove('is-invalid');
        if (errEl) errEl.textContent = '';
        return true;
    }
}


function isValidBdMobile(val) {
    return /^01[3-9][0-9]{8}$/.test(val.trim());
}

function isValidEmail(val) {
   return /^[a-zA-Z0-9][a-zA-Z0-9._%+-]{2,}@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com|icloud\.com|[a-zA-Z0-9.-]+\.(edu\.bd|gov\.bd|ac\.bd|com\.bd|org\.bd))$/.test(val.trim().toLowerCase());
}

function checkBirthDate(dobStr) {
    if (!dobStr) return 'Birth date is required.';
    const dob = new Date(dobStr + 'T00:00:00');
    if (isNaN(dob.getTime())) return 'Enter a valid birth date.';
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    if (dob >= today) return 'Birth date cannot be today or in the future.';
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    if (age < 13 || age > 100) return 'Age must be between 13 and 100 years.';
    return '';
}

function validateLoginForm(e) {
    const idEl = document.getElementById('login_identifier');
    const pwEl = document.getElementById('login_password');
    const idVal = idEl.value.trim();
    const pwVal = pwEl.value;

    let ok = true;
    if (!isValidBdMobile(idVal) && !isValidEmail(idVal)) {
        ok = setFieldError(idEl, 'err_login_identifier', 'Enter a valid 11-digit BD mobile (017XXXXXXXX) or email.') && ok;
    } else {
        setFieldError(idEl, 'err_login_identifier', '');
    }

    if (pwVal.length < 6) {
        ok = setFieldError(pwEl, 'err_login_password', 'Password must be at least 6 characters.') && ok;
    } else {
        setFieldError(pwEl, 'err_login_password', '');
    }

    if (!ok) e.preventDefault();
    return ok;
}

function validateRegisterForm(e) {
    const nameEl = document.getElementById('reg_name');
    const mobileEl = document.getElementById('reg_mobile');
    const dobEl = document.getElementById('reg_dob');
    const emailEl = document.getElementById('reg_email');
    const addrEl = document.getElementById('reg_address');
    const passEl = document.getElementById('reg_password');
    const confEl = document.getElementById('reg_confirm');

    let ok = true;

    if (!/^[a-zA-Z\s\.]{3,80}$/.test(nameEl.value.trim())) {
        ok = setFieldError(nameEl, 'err_reg_name', 'Name must be 3-80 letters only (no numbers/symbols).') && ok;
    } else {
        setFieldError(nameEl, 'err_reg_name', '');
    }

    if (!isValidBdMobile(mobileEl.value)) {
        ok = setFieldError(mobileEl, 'err_reg_mobile', 'Enter valid 11-digit BD mobile (starts with 013-019).') && ok;
    } else {
        setFieldError(mobileEl, 'err_reg_mobile', '');
    }

    const dobErr = checkBirthDate(dobEl.value);
    ok = setFieldError(dobEl, 'err_reg_dob', dobErr) && ok;

    const emailVal = emailEl.value.trim();
    if (emailVal !== '' && !isValidEmail(emailVal)) {
        ok = setFieldError(emailEl, 'err_reg_email', 'Enter a valid email address or leave blank.') && ok;
    } else {
        setFieldError(emailEl, 'err_reg_email', '');
    }

    const addrVal = addrEl.value.trim();
    if (addrVal.length < 5 || addrVal.length > 180) {
        ok = setFieldError(addrEl, 'err_reg_address', 'Address must be 5 to 180 characters.') && ok;
    } else {
        setFieldError(addrEl, 'err_reg_address', '');
    }

    if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,64}$/.test(passEl.value)) {
        ok = setFieldError(passEl, 'err_reg_password', 'Min 8 chars with 1 uppercase, 1 lowercase, and 1 number.') && ok;
    } else {
        setFieldError(passEl, 'err_reg_password', '');
    }

    if (confEl.value !== passEl.value || confEl.value === '') {
        ok = setFieldError(confEl, 'err_reg_confirm', 'Passwords do not match.') && ok;
    } else {
        setFieldError(confEl, 'err_reg_confirm', '');
    }

    if (!ok) e.preventDefault();
    return ok;
}


function ajaxSearchTrains() {
    const q = document.getElementById('trainSearchInput')?.value.trim() || '';
    const station = document.getElementById('trainStationSelect')?.value || 'All';
    const status = document.getElementById('trainStatusSelect')?.value || 'All';
    const loading = document.getElementById('trainLoadingBox');
    const tbody = document.getElementById('trainTableBody');
    if (!tbody) return;

    const params = new URLSearchParams({ q, station, status });
    if (loading) loading.style.display = 'block';

    fetch('ajax_trains.php?' + params.toString())
        .then(r => r.json())
        .then(res => {
            if (loading) loading.style.display = 'none';
            tbody.innerHTML = '';
            if (!res.data || res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:16px;">No matching trains found.</td></tr>';
                return;
            }
            res.data.forEach(t => {
                const tr = document.createElement('tr');
                const bClass = t.current_status === 'Delayed' ? 'badge-delayed' : 'badge-approved';
                const delayTxt = Number(t.delay_minutes) > 0 ? `${escapeText(t.delay_minutes)} mins delay` : 'On Schedule';
                tr.innerHTML = `
                    <td><strong><a href="train_details.php?id=${encodeURIComponent(t.id)}" style="color:var(--gh-green-dark);">${escapeText(t.train_name)} (${escapeText(t.train_code)})</a></strong></td>
                    <td>${escapeText(t.station_name)}</td>
                    <td>${escapeText(t.origin)} &rarr; ${escapeText(t.destination)}</td>
                    <td>Dep: ${escapeText(t.departure_time)}<br><small>Arr: ${escapeText(t.arrival_time)}</small></td>
                    <td>PF #${escapeText(t.platform_no)}</td>
                    <td><span class="badge ${bClass}">${escapeText(t.current_status)}</span><br><small>${delayTxt}</small></td>
                    <td><a href="train_details.php?id=${encodeURIComponent(t.id)}" class="btn btn-outline btn-sm">View Details</a></td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(() => {
            if (loading) loading.style.display = 'none';
            tbody.innerHTML = '<tr><td colspan="7" style="color:var(--gh-red);text-align:center;">Error loading trains.</td></tr>';
        });
}


function ajaxSearchBuses() {
    const q = document.getElementById('busSearchInput')?.value.trim() || '';
    const loading = document.getElementById('busLoadingBox');
    const tbody = document.getElementById('busTableBody');
    if (!tbody) return;

    const params = new URLSearchParams({ q });
    if (loading) loading.style.display = 'block';

    fetch('ajax_buses.php?' + params.toString())
        .then(r => r.json())
        .then(res => {
            if (loading) loading.style.display = 'none';
            tbody.innerHTML = '';
            if (!res.data || res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:16px;">No matching bus routes found.</td></tr>';
                return;
            }
            res.data.forEach(b => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong><a href="bus_details.php?id=${encodeURIComponent(b.id)}" style="color:var(--gh-green-dark);">${escapeText(b.operator_name)}</a></strong></td>
                    <td>${escapeText(b.origin)} &rarr; ${escapeText(b.destination)}</td>
                    <td><small>${escapeText(b.major_stops)}</small></td>
                    <td><strong>${escapeText(b.estimated_fare)}</strong></td>
                    <td><small>${escapeText(b.operating_hours)}</small></td>
                    <td><a href="bus_details.php?id=${encodeURIComponent(b.id)}" class="btn btn-outline btn-sm">Route Details</a></td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(() => {
            if (loading) loading.style.display = 'none';
            tbody.innerHTML = '<tr><td colspan="6" style="color:var(--gh-red);text-align:center;">Error loading bus routes.</td></tr>';
        });
}

function ajaxFilterNotices() {
    const q = document.getElementById('noticeSearchInput')?.value.trim() || '';
    const category = document.getElementById('noticeCategorySelect')?.value || 'All';
    const date = document.getElementById('noticeDateInput')?.value || '';
    const loading = document.getElementById('noticeLoadingBox');
    const tbody = document.getElementById('noticeTableBody');
    if (!tbody) return;

    const params = new URLSearchParams({ q, category, date });
    if (loading) loading.style.display = 'block';

    fetch('ajax_notices.php?' + params.toString())
        .then(r => r.json())
        .then(res => {
            if (loading) loading.style.display = 'none';
            tbody.innerHTML = '';
            if (!res.data || res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:16px;">No public notices match your filter.</td></tr>';
                return;
            }
            res.data.forEach(n => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong><a href="notice_details.php?id=${encodeURIComponent(n.id)}" style="color:var(--gh-green-dark);">${escapeText(n.title)}</a></strong></td>
                    <td><span class="badge badge-approved">${escapeText(n.category)}</span></td>
                    <td>${escapeText(n.location)}</td>
                    <td>${escapeText(n.publication_date)}</td>
                    <td><span class="badge badge-verified">${escapeText(n.approval_status)}</span></td>
                    <td><a href="notice_details.php?id=${encodeURIComponent(n.id)}" class="btn btn-outline btn-sm">Read Notice</a></td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(() => {
            if (loading) loading.style.display = 'none';
            tbody.innerHTML = '<tr><td colspan="6" style="color:var(--gh-red);text-align:center;">Error filtering notices.</td></tr>';
        });
}


function loadHelplinesViaXml() {
    const category = document.getElementById('xmlCategoryFilter')?.value || 'All';
    const verified = document.getElementById('xmlVerifiedFilter')?.value || 'All';
    const loading = document.getElementById('xmlLoadingBox');
    const tbody = document.getElementById('xmlHelplineTableBody');
    if (!tbody) return;

    if (loading) loading.style.display = 'block';

    const xhr = new XMLHttpRequest();
    xhr.open('GET', `helplines_xml.php?category=${encodeURIComponent(category)}&verified=${encodeURIComponent(verified)}`, true);
    xhr.timeout = 8000;

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (loading) loading.style.display = 'none';
            if (xhr.status === 200 && xhr.responseXML) {
                const nodes = xhr.responseXML.getElementsByTagName('helpline');
                tbody.innerHTML = '';
                if (nodes.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:16px;">No helpline records found.</td></tr>';
                    return;
                }
                for (let i = 0; i < nodes.length; i++) {
                    const node = nodes[i];
                    const name = node.getElementsByTagName('name')[0]?.textContent || '';
                    const cat = node.getElementsByTagName('category')[0]?.textContent || '';
                    const loc = node.getElementsByTagName('location')[0]?.textContent || '';
                    const phone = node.getElementsByTagName('phone')[0]?.textContent || '';
                    const details = node.getElementsByTagName('details')[0]?.textContent || '';
                    const ver = node.getElementsByTagName('verified')[0]?.textContent || 'Demo';
                    const bClass = ver === 'Verified' ? 'badge-verified' : 'badge-demo';
                    const bText = ver === 'Verified' ? 'Verified Official' : 'Demo Record';

                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${escapeText(name)}</strong><br><small style="color:var(--text-muted);">${escapeText(details)}</small></td>
                        <td>${escapeText(cat)}</td>
                        <td>${escapeText(loc)}</td>
                        <td><strong>${escapeText(phone)}</strong></td>
                        <td><span class="badge ${bClass}">${escapeText(bText)}</span></td>
                    `;
                    tbody.appendChild(tr);
                }
            } else {
                tbody.innerHTML = '<tr><td colspan="5" style="color:var(--gh-red);text-align:center;">Failed to load helpline directory.</td></tr>';
            }
        }
    };
    xhr.send();
}

function focusGazipurZone(lat, lng, title, btnEl) {
    const iframe = document.getElementById('gazipurOsmFrame');
    const titleEl = document.getElementById('activeMapZoneTitle');
    if (!iframe) return;

    const delta = 0.025;
    const minLng = (lng - delta).toFixed(5);
    const minLat = (lat - delta).toFixed(5);
    const maxLng = (lng + delta).toFixed(5);
    const maxLat = (lat + delta).toFixed(5);

    iframe.src = `https://www.openstreetmap.org/export/embed.html?bbox=${minLng}%2C${minLat}%2C${maxLng}%2C${maxLat}&layer=mapnik&marker=${lat}%2C${lng}`;
    if (titleEl) titleEl.textContent = 'Selected Location: ' + title;

    document.querySelectorAll('.map-area-item').forEach(el => el.classList.remove('active-zone'));
    if (btnEl) btnEl.classList.add('active-zone');
}
