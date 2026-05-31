document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('equipment-search');
    var typeFilter  = document.getElementById('equipment-type-filter');
    var list        = document.getElementById('equipment-items-list');

    if (!searchInput || !typeFilter || !list) return;

    var debounceTimer;

    function doSearch() {
        var search = searchInput.value.trim();
        var type   = typeFilter.value;

        var url = '../../api/api_equipment.php'
            + '?search=' + encodeURIComponent(search)
            + '&type='   + encodeURIComponent(type);

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (items) {
            list.innerHTML = '';

            if (items.length === 0) {
                var empty = document.createElement('li');
                empty.className = 'equipment-item__empty';
                empty.textContent = 'No equipment found.';
                list.appendChild(empty);
                return;
            }

            items.forEach(function (item) {
                list.appendChild(buildItem(item));
            });
        })
        .catch(function () {});
    }

    function buildItem(item) {
        var details = document.createElement('details');
        details.className = 'equipment-item card';

        var summary = document.createElement('summary');
        summary.className = 'equipment-item__head';

        var nameSpan = document.createElement('span');
        nameSpan.className = 'equipment-item__name';
        nameSpan.textContent = item.name;

        var toggleSpan = document.createElement('span');
        toggleSpan.className = 'equipment-item__toggle';
        toggleSpan.textContent = '+';

        var badgesSpan = document.createElement('span');
        badgesSpan.className = 'equipment-item__badges';

        var typeBadge = document.createElement('span');
        typeBadge.className = 'badge badge--tag equipment-badge--' + item.type;
        typeBadge.textContent = item.type.charAt(0).toUpperCase() + item.type.slice(1);

        var statusBadge = document.createElement('span');
        statusBadge.className = 'badge equipment-badge--status--' + item.status;
        statusBadge.textContent = item.status.charAt(0).toUpperCase() + item.status.slice(1);

        var qty = document.createElement('strong');
        qty.className = 'equipment-item__qty';
        qty.textContent = item.total_quantity + ' units';

        badgesSpan.appendChild(typeBadge);
        badgesSpan.appendChild(statusBadge);
        badgesSpan.appendChild(qty);

        summary.appendChild(nameSpan);
        summary.appendChild(toggleSpan);
        summary.appendChild(badgesSpan);
        details.appendChild(summary);

        var rooms = item.rooms || [];
        if (rooms.length > 0) {
            var ul = document.createElement('ul');
            ul.className = 'equipment-item__rooms';
            rooms.forEach(function (room) {
                var li = document.createElement('li');
                li.className = 'equipment-item__room';

                var roomName = document.createElement('span');
                roomName.className = 'equipment-item__room-name';
                roomName.textContent = room.name;

                var roomQty = document.createElement('span');
                roomQty.className = 'equipment-item__room-qty';
                roomQty.textContent = room.quantity + ' units';

                li.appendChild(roomName);
                li.appendChild(roomQty);
                ul.appendChild(li);
            });
            details.appendChild(ul);
        } else {
            var noRooms = document.createElement('p');
            noRooms.className = 'equipment-item__no-rooms';
            noRooms.textContent = 'Not assigned to any room.';
            details.appendChild(noRooms);
        }

        return details;
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(doSearch, 250);
    });

    typeFilter.addEventListener('change', doSearch);
});
