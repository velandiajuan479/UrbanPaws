(function () {
    'use strict';

    function parseRoutes(element) {
        try {
            var routes = JSON.parse(element.dataset.routes || '[]');
            return Array.isArray(routes) ? routes : [];
        } catch (error) {
            return [];
        }
    }

    function parsePolyline(value) {
        try {
            var path = JSON.parse(value || '[]');
            return Array.isArray(path) ? path : [];
        } catch (error) {
            return [];
        }
    }

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function money(value) {
        return '$' + Math.round(Number(value) || 0).toLocaleString('es-CO');
    }

    function initRoutesMap(element) {
        if (!element || element.dataset.routesMapInit === '1' || !window.google || !google.maps) {
            return;
        }

        var map = element.upServMap || UrbanPawsServMap.initMapElement(element);
        if (!map) {
            return;
        }

        element.dataset.routesMapInit = '1';

        var routes = parseRoutes(element);
        var clientLat = parseFloat(element.dataset.clienteLat);
        var clientLng = parseFloat(element.dataset.clienteLng);
        var clientName = element.dataset.clienteNombre || 'Tu ubicación';
        var bounds = new google.maps.LatLngBounds();

        google.maps.importLibrary('marker').then(function (markerLibrary) {
            var infoWindow = new google.maps.InfoWindow();

            if (isFinite(clientLat) && isFinite(clientLng)) {
                var clientPosition = { lat: clientLat, lng: clientLng };
                new markerLibrary.AdvancedMarkerElement({
                    map: map,
                    position: clientPosition,
                    title: clientName,
                    content: new markerLibrary.PinElement({
                        glyphText: 'T',
                        background: '#c46a4a',
                        borderColor: '#ffffff',
                        glyphColor: '#ffffff'
                    })
                });
                bounds.extend(clientPosition);
            }

            routes.forEach(function (route) {
                var lat = parseFloat(route.lat_ini);
                var lng = parseFloat(route.lng_ini);
                if (!isFinite(lat) || !isFinite(lng)) {
                    return;
                }

                var position = { lat: lat, lng: lng };
                var marker = new markerLibrary.AdvancedMarkerElement({
                    map: map,
                    position: position,
                    title: route.nomrut || 'Ruta',
                    content: new markerLibrary.PinElement({
                        glyphText: 'A',
                        background: '#20372d',
                        borderColor: '#ffffff',
                        glyphColor: '#ffffff'
                    })
                });

                marker.addListener('click', function () {
                    var distance = route.distancia_cliente_km !== null && route.distancia_cliente_km !== undefined
                        ? Number(route.distancia_cliente_km).toFixed(1) + ' km de ti'
                        : 'Distancia no disponible';
                    infoWindow.setContent(
                        '<div><strong>' + escapeHtml(route.nomrut) + '</strong><br>'
                        + escapeHtml(route.paseador || 'Paseador') + '<br>'
                        + escapeHtml(route.direccion_rut || 'Punto A sin dirección') + '<br>'
                        + escapeHtml(distance) + '<br>'
                        + escapeHtml(money(route.precioini)) + '</div>'
                    );
                    infoWindow.open({ map: map, anchor: marker });
                });

                bounds.extend(position);

                var path = parsePolyline(route.polylinerut);
                if (path.length > 1) {
                    new google.maps.Polyline({
                        map: map,
                        path: path.map(function (point) {
                            return { lat: Number(point[0]), lng: Number(point[1]) };
                        }),
                        strokeColor: '#385746',
                        strokeOpacity: 0.35,
                        strokeWeight: 3
                    });
                }
            });

            if (!bounds.isEmpty()) {
                map.fitBounds(bounds, 40);
            }
        });
    }

    function initAll() {
        document.querySelectorAll('[data-routes-map]').forEach(initRoutesMap);
    }

    document.addEventListener('urbanpaws:maps-ready', initAll);

    if (window.google && window.google.maps) {
        initAll();
    }
})();
