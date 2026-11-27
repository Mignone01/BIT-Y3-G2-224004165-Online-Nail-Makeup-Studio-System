(function () {
  'use strict';

  // ---- mobile menu ----
  var btn = document.querySelector('.menu-btn'), nav = document.getElementById('nav');
  if (btn) btn.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open);
  });

  // ---- confirm before delete ----
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) { if (!confirm(f.dataset.confirm)) ev.preventDefault(); });
  });

  // ---- form validation ----
  var rules = {
    required: function (v) { return v.trim() !== '' || 'This field is required.'; },
    min: function (v, n) { return v.trim().length >= +n || 'Use at least ' + n + ' characters.'; },
    phone: function (v) { return /^\+?[0-9 ]{9,15}$/.test(v) || 'Enter a valid phone number, e.g. +250788000000.'; },
    email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || 'Enter a valid email address.'; },
    username: function (v) { return /^[A-Za-z0-9_]{3,30}$/.test(v) || '3 to 30 letters, numbers or underscores.'; },
    password: function (v) { return (v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v)) || 'At least 8 characters with a letter and a number.'; },
    number: function (v) { return (v !== '' && !isNaN(v) && +v >= 0) || 'Enter a number, 0 or more.'; },
    future: function (v) { return (v !== '' && new Date(v) > new Date()) || 'Choose a date and time in the future.'; },
    match: function (v, other, form) { return v === form.elements[other].value || 'Passwords do not match.'; }
  };
  function check(field, form) {
    var list = (field.dataset.rule || '').split('|'), msg = true, i, p;
    for (i = 0; i < list.length && msg === true; i++) {
      p = list[i].split(':');
      if (rules[p[0]] && (p[0] === 'required' || field.value !== '' || p[0] === 'future')) msg = rules[p[0]](field.value, p[1], form);
    }
    var old = field.parentNode.querySelector('.field-error');
    if (old) old.remove();
    field.classList.toggle('invalid', msg !== true);
    if (msg !== true) {
      var s = document.createElement('span');
      s.className = 'field-error'; s.textContent = msg;
      field.parentNode.appendChild(s);
    }
    return msg === true;
  }
  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    var fields = form.querySelectorAll('[data-rule]');
    fields.forEach(function (f) { f.addEventListener('blur', function () { check(f, form); }); });
    form.addEventListener('submit', function (ev) {
      var ok = true;
      fields.forEach(function (f) { if (!check(f, form)) ok = false; });
      if (!ok) { ev.preventDefault(); var bad = form.querySelector('.invalid'); if (bad) bad.focus(); }
    });
  });

  // ---- live search (Fetch + JSON API) ----
  var q = document.getElementById('q'), box = document.getElementById('results'), timer;
  function el(tag, text, cls) { var n = document.createElement(tag); if (text) n.textContent = text; if (cls) n.className = cls; return n; }
  function draw(items) {
    box.textContent = '';
    if (!items.length) { box.appendChild(el('p', 'No services match your search.')); return; }
    items.forEach(function (s) {
      var c = el('article', '', 'card');
      c.appendChild(el('h3', s.name));
      c.appendChild(el('p', s.category.charAt(0).toUpperCase() + s.category.slice(1) + ', ' + s.duration_minutes + ' min', 'muted'));
      c.appendChild(el('p', 'RWF ' + Number(s.price).toLocaleString('en-US', { maximumFractionDigits: 0 }), 'price'));
      var a = el('a', 'Book this'); a.href = 'index.php?r=book&service=' + encodeURIComponent(s.service_id); c.appendChild(a);
      if (box.dataset.admin === '1') {
        var row = el('div', '', 'row'), ed = el('a', 'Edit'); ed.href = 'index.php?r=service_form&id=' + encodeURIComponent(s.service_id);
        var f = document.createElement('form'); f.method = 'post'; f.action = 'index.php?r=service_delete'; f.className = 'inline'; f.dataset.confirm = 'Delete this service?';
        [['csrf', box.dataset.csrf], ['id', s.service_id]].forEach(function (p) { var i = document.createElement('input'); i.type = 'hidden'; i.name = p[0]; i.value = p[1]; f.appendChild(i); });
        var d = el('button', 'Delete', 'link danger'); f.appendChild(d);
        f.addEventListener('submit', function (ev) { if (!confirm(f.dataset.confirm)) ev.preventDefault(); });
        row.appendChild(ed); row.appendChild(f); c.appendChild(row);
      }
      box.appendChild(c);
    });
  }
  if (q && box) q.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(function () {
      fetch('index.php?r=api_services&q=' + encodeURIComponent(q.value.trim()), { headers: { Accept: 'application/json' } })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(draw)
        .catch(function () { box.textContent = ''; box.appendChild(el('p', 'Search is unavailable right now. Reload the page and try again.')); });
    }, 250);
  });

  // ---- booking availability ----
  var bookingForm = document.getElementById('booking-form');
  if (bookingForm) {
    var serviceField = document.getElementById('booking-service');
    var staffField = document.getElementById('booking-staff');
    var timeField = document.getElementById('booking-time');
    var availability = document.getElementById('availability');
    var timesBox = document.getElementById('available-times');
    var requestNumber = 0;
    var checkedSlots = [];
    Array.prototype.forEach.call(staffField.options, function (option) { option.dataset.label = option.textContent; });

    function refreshAvailability() {
      var thisRequest = ++requestNumber;
      var day = timeField.value.slice(0, 10);
      var serviceId = serviceField.value;
      timesBox.textContent = '';
      checkedSlots = [];
      if (!day || !serviceId) {
        Array.prototype.forEach.call(staffField.options, function (option) {
          option.textContent = option.dataset.label;
          option.disabled = false;
        });
        availability.textContent = 'Choose a service and day to check staff availability.';
        availability.className = 'availability';
        return;
      }
      availability.textContent = 'Checking availability...';
      availability.className = 'availability';
      fetch('index.php?r=api_availability&service_id=' + encodeURIComponent(serviceId) +
        '&day=' + encodeURIComponent(day),
        { headers: { Accept: 'application/json' } })
        .then(function (r) { if (!r.ok) throw new Error('Availability request failed'); return r.json(); })
        .then(function (result) {
          if (thisRequest !== requestNumber) return;
          var selectedStaff = staffField.value;
          var staffResults = result.staff || [];
          var staffById = {};
          staffResults.forEach(function (member) { staffById[String(member.staff_id)] = member; });
          Array.prototype.forEach.call(staffField.options, function (option) {
            if (!option.value) return;
            var member = staffById[option.value];
            if (!member) return;
            option.textContent = member.name + ', ' + member.specialization +
              (member.available ? ' (Available)' : ' (Unavailable)');
            option.disabled = !member.available;
          });
          if (selectedStaff && staffField.options[staffField.selectedIndex].disabled) staffField.value = '';
          if (!staffResults.length || !staffResults.some(function (member) { return member.available; })) {
            var today = new Date();
            var todayKey = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
            availability.textContent = day < todayKey
              ? 'That day has passed. Choose a future day.'
              : 'All staff members are unavailable for this service on that day.';
            availability.className = 'availability unavailable';
            return;
          }
          if (!staffField.value) {
            availability.textContent = selectedStaff
              ? 'That staff member is unavailable. Choose an available staff member.'
              : 'Unavailable staff are marked in the list. Choose an available staff member.';
            availability.className = 'availability unavailable';
            return;
          }
          checkedSlots = (staffById[staffField.value] || {}).slots || [];
          if (!checkedSlots.length) {
            availability.textContent = 'That staff member is unavailable for this service on that day.';
            availability.className = 'availability unavailable';
            return;
          }
          updateSelectedTime();
          var heading = el('p', 'Available start times for this service and staff member:', 'muted');
          timesBox.appendChild(heading);
          var list = el('div', '', 'time-options');
          checkedSlots.forEach(function (slot) {
            var choice = el('button', slot, 'time-option');
            choice.type = 'button';
            choice.addEventListener('click', function () {
              timeField.value = day + 'T' + slot;
              updateSelectedTime();
              check(timeField, bookingForm);
            });
            list.appendChild(choice);
          });
          timesBox.appendChild(list);
        })
        .catch(function () {
          if (thisRequest !== requestNumber) return;
          availability.textContent = 'Could not check availability. Please try again.';
          availability.className = 'availability unavailable';
        });
    }

    function updateSelectedTime() {
      var selected = timeField.value.slice(11, 16);
      var isAvailable = selected && checkedSlots.indexOf(selected) !== -1;
      availability.textContent = isAvailable
        ? 'That time is available for the selected service and staff member.'
        : 'Openings are available that day. Choose an available time below.';
      availability.className = 'availability ' + (isAvailable ? 'available' : 'unavailable');
    }

    serviceField.addEventListener('change', refreshAvailability);
    staffField.addEventListener('change', refreshAvailability);
    timeField.addEventListener('change', refreshAvailability);
    if (timeField.value) refreshAvailability();
  }
})();
