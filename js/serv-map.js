(function () {
    'use strict';

    var config = window.URBANPAWS_MAPS || {};

    function isReady() {
        return !!(window.google && window.google.maps);
    }

    function number(value, fallback) {
        var parsed = parseFloat(value);
        return isFinite(parsed) ? parsed : fallback;
    }

    function initMapElement(element) {
        if (!isReady() || !element || element.dataset.servMapInit === '1') {
            return null;
        }

        var lat = number(element.dataset.lat, 4.7110);
        var lng = number(element.dataset.lng, -74.0721);
        var zoom = number(element.dataset.zoom, 13);
        var mapId = element.dataset.mapId || 'DEMO_MAP_ID';

        var map = new google.maps.Map(element, {
            center: { lat: lat, lng: lng },
            zoom: zoom,
            mapId: mapId,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: true
        });

        element.dataset.servMapInit = '1';
        element.upServMap = map;
        return map;
    }

    function initAll() {
        document.querySelectorAll('[data-serv-map]').forEach(initMapElement);
    }

    function init() {
        if (!isReady()) {
            return;
        }

        initAll();
        document.dispatchEvent(new CustomEvent('urbanpaws:maps-ready'));
    }

    window.upInitServMap = init;
    window.UrbanPawsServMap = {
        config: config,
        isReady: isReady,
        init: init,
        initAll: initAll,
        initMapElement: initMapElement
    };

    document.addEventListener('DOMContentLoaded', function () {
        if (!config.key) {
            document.querySelectorAll('[data-serv-map]').forEach(function (element) {
                element.setAttribute('data-map-status', 'no-key');
            });
            return;
        }

        if (isReady()) {
            init();
        }
    });
})();
