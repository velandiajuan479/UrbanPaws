(function () {
    'use strict';

    function parseRoute(element) {
        try {
            return JSON.parse(element.dataset.route || '{}');
        } catch (error) {
            return {};
        }
    }

    function number(value, fallback) {
        var parsed = parseFloat(value);
        return isFinite(parsed) ? parsed : fallback;
    }

    function formatLatLng(location) {
        var lat = typeof location.lat === 'function' ? location.lat() : location.lat;
        var lng = typeof location.lng === 'function' ? location.lng() : location.lng;
        return Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6);
    }

    function initEditor(element) {
        if (!element || element.dataset.routeEditorInit === '1' || !window.google || !google.maps) {
            return;
        }

        var form = element.closest('form');
        if (!form) {
            return;
        }

        var routeData = parseRoute(element);
        var status = form.querySelector('[data-route-status]');
        var map = element.upServMap || UrbanPawsServMap.initMapElement(element);
        var points = { A: null, B: null };
        var markers = { A: null, B: null };
        var routePolylines = [];
        var activePoint = 'A';
        var geocoder = new google.maps.Geocoder();
        var RouteClass = null;

        element.dataset.routeEditorInit = '1';

        function field(name) {
            return form.elements[name] || null;
        }

        function setField(name, value) {
            var input = field(name);
            if (input) {
                input.value = value === null || value === undefined ? '' : value;
            }
        }

        function getField(name) {
            var input = field(name);
            return input ? input.value : '';
        }

        function setStatus(message) {
            if (status) {
                status.textContent = message;
            }
        }

        function setActivePoint(point) {
            activePoint = point;
            form.querySelectorAll('[data-route-point]').forEach(function (card) {
                card.classList.toggle('is-active', card.dataset.routePoint === point);
            });
            form.querySelectorAll('[data-route-mode]').forEach(function (button) {
                button.setAttribute('aria-pressed', button.dataset.routeMode === point ? 'true' : 'false');
            });
            form.querySelectorAll('[data-route-input]').forEach(function (input) {
                input.classList.toggle('is-active', input.dataset.routeInput === point);
            });
        }

        function clearRoute() {
            routePolylines.forEach(function (polyline) { polyline.setMap(null); });
            routePolylines = [];
        }

        function drawPath(path) {
            clearRoute();
            if (!Array.isArray(path) || path.length < 2) {
                return;
            }

            var polyline = new google.maps.Polyline({
                map: map,
                path: path.map(function (point) { return { lat: Number(point[0]), lng: Number(point[1]) }; }),
                strokeColor: '#20372d',
                strokeOpacity: 0.9,
                strokeWeight: 4
            });
            routePolylines = [polyline];

            var bounds = new google.maps.LatLngBounds();
            path.forEach(function (point) {
                bounds.extend({ lat: Number(point[0]), lng: Number(point[1]) });
            });
            if (!bounds.isEmpty()) {
                map.fitBounds(bounds);
            }
        }

        function updateMarker(key, location) {
            if (markers[key]) {
                markers[key].position = location;
                return;
            }

            markers[key] = new google.maps.marker.AdvancedMarkerElement({
                map: map,
                position: location,
                title: 'Punto ' + key,
                content: new google.maps.marker.PinElement({
                    glyphText: key,
                    background: key === 'A' ? '#20372d' : '#b45309',
                    borderColor: '#ffffff',
                    glyphColor: '#ffffff'
                })
            });
        }

        function setPoint(key, location, address) {
            points[key] = { location: location, address: address || '' };
            setField('lat_' + (key === 'A' ? 'ini' : 'fin'), location.lat());
            setField('lng_' + (key === 'A' ? 'ini' : 'fin'), location.lng());
            setField(key === 'A' ? 'direccion_rut' : 'direccion_fin', address || formatLatLng(location));
            setField(key === 'A' ? 'punto_a' : 'punto_b', address || formatLatLng(location));

            var label = form.querySelector('[data-route-label="' + key + '"]');
            if (label) {
                label.textContent = address || formatLatLng(location);
            }

            updateMarker(key, location);
            clearRoute();
            setField('distrut', '');
            setField('duracion_min', '');
            setField('polylinerut', '');
            setStatus('Punto ' + key + ' marcado.');

            if (key === 'A' && !points.B) {
                setActivePoint('B');
            }

            if (points.A && points.B) {
                calculateRoute();
            }
        }

        function reverseGeocode(location) {
            return new Promise(function (resolve) {
                geocoder.geocode({ location: location }, function (results, geocodeStatus) {
                    if (geocodeStatus === 'OK' && results && results[0]) {
                        resolve(results[0].formatted_address || '');
                        return;
                    }
                    resolve('');
                });
            });
        }

        function bindAutocomplete(widget, key) {
            widget.addEventListener('gmp-select', async function (event) {
                setStatus('Cargando punto ' + key + '...');
                try {
                    var place = event.placePrediction.toPlace();
                    await place.fetchFields({ fields: ['displayName', 'formattedAddress', 'location'] });
                    if (!place.location) {
                        throw new Error('El lugar no tiene coordenadas.');
                    }
                    setPoint(key, place.location, place.formattedAddress || place.displayName || '');
                } catch (error) {
                    console.error(error);
                    setStatus('No se pudo cargar el punto ' + key + ': ' + (error && error.message ? error.message : 'error desconocido'));
                }
            });

            widget.addEventListener('gmp-error', function (event) {
                console.error('Places API:', event);
                setStatus('Places API (New) respondió con error. Revisa su habilitación y restricciones.');
            });
        }

        async function calculateRoute() {
            if (!RouteClass) {
                return;
            }

            if (!points.A || !points.B) {
                setStatus('Marca los puntos A y B con clic en el mapa.');
                return;
            }

            setStatus('Enrutando A→B→A...');

            try {
                var result = await RouteClass.computeRoutes({
                    origin: points.A.location,
                    destination: points.A.location,
                    intermediates: [{ location: points.B.location }],
                    travelMode: 'WALKING',
                    fields: ['path', 'distanceMeters', 'durationMillis', 'viewport']
                });

                if (!result.routes || !result.routes.length) {
                    setStatus('No se pudo calcular la ruta.');
                    return;
                }

                var route = result.routes[0];
                var path = [];

                clearRoute();
                routePolylines = route.createPolylines();
                routePolylines.forEach(function (polyline) {
                    polyline.setMap(map);
                    polyline.getPath().forEach(function (latLng) {
                        path.push([latLng.lat(), latLng.lng()]);
                    });
                });

                if (route.viewport) {
                    map.fitBounds(route.viewport);
                }

                var km = (route.distanceMeters / 1000).toFixed(2);
                var minutes = Math.max(1, Math.round(route.durationMillis / 60000));
                setField('distrut', km);
                setField('duracion_min', minutes);
                setField('polylinerut', JSON.stringify(path));
                setStatus('Ruta A→B→A calculada: ' + km + ' km / ' + minutes + ' min.');
            } catch (error) {
                console.error(error);
                setStatus('Error al enrutar: ' + (error && error.message ? error.message : 'desconocido'));
            }
        }

        async function init() {
            await google.maps.importLibrary('marker');
            var routesLibrary = await google.maps.importLibrary('routes');
            RouteClass = routesLibrary.Route;

            var originHost = form.querySelector('[data-route-autocomplete="A"]');
            var destinationHost = form.querySelector('[data-route-autocomplete="B"]');
            if (originHost || destinationHost) {
                var placesLibrary = await google.maps.importLibrary('places');
                var PlaceAutocompleteElement = placesLibrary.PlaceAutocompleteElement;

                if (originHost) {
                    var originAutocomplete = new PlaceAutocompleteElement();
                    originAutocomplete.placeholder = 'Buscar punto A';
                    originHost.appendChild(originAutocomplete);
                    bindAutocomplete(originAutocomplete, 'A');
                }

                if (destinationHost) {
                    var destinationAutocomplete = new PlaceAutocompleteElement();
                    destinationAutocomplete.placeholder = 'Buscar punto B';
                    destinationHost.appendChild(destinationAutocomplete);
                    bindAutocomplete(destinationAutocomplete, 'B');
                }
            }

            form.querySelectorAll('[data-route-point]').forEach(function (card) {
                card.addEventListener('click', function () {
                    setActivePoint(card.dataset.routePoint);
                });
            });

            form.querySelectorAll('[data-route-mode]').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();
                    setActivePoint(button.dataset.routeMode);
                });
            });

            form.querySelectorAll('[data-route-input]').forEach(function (input) {
                input.addEventListener('click', function () {
                    setActivePoint(input.dataset.routeInput);
                });
                input.addEventListener('focus', function () {
                    setActivePoint(input.dataset.routeInput);
                });
            });

            map.addListener('click', async function (event) {
                var target = activePoint;
                setStatus('Obteniendo dirección del punto ' + target + '...');
                var address = await reverseGeocode(event.latLng);
                setPoint(target, event.latLng, address);
            });

            var routeButton = form.querySelector('[data-route-calculate]');
            if (routeButton) {
                routeButton.addEventListener('click', calculateRoute);
            }

            var initialPath = routeData.polylinerut ? JSON.parse(routeData.polylinerut) : [];
            if (Array.isArray(initialPath) && initialPath.length > 1) {
                drawPath(initialPath);
            }

            setActivePoint('A');
        }

        if (routeData.lat_ini !== undefined && routeData.lng_ini !== undefined
            && routeData.lat_ini !== '' && routeData.lng_ini !== '') {
            var locationA = new google.maps.LatLng(number(routeData.lat_ini, 4.7110), number(routeData.lng_ini, -74.0721));
            points.A = { location: locationA, address: routeData.direccion_rut || '' };
            setField('punto_a', routeData.direccion_rut || formatLatLng(locationA));
            updateMarker('A', locationA);
            var labelA = form.querySelector('[data-route-label="A"]');
            if (labelA) {
                labelA.textContent = routeData.direccion_rut || formatLatLng(locationA);
            }
        }

        if (routeData.lat_fin !== undefined && routeData.lng_fin !== undefined
            && routeData.lat_fin !== '' && routeData.lng_fin !== '') {
            var locationB = new google.maps.LatLng(number(routeData.lat_fin, 4.7110), number(routeData.lng_fin, -74.0721));
            points.B = { location: locationB, address: routeData.direccion_fin || '' };
            setField('punto_b', routeData.direccion_fin || formatLatLng(locationB));
            updateMarker('B', locationB);
            var labelB = form.querySelector('[data-route-label="B"]');
            if (labelB) {
                labelB.textContent = routeData.direccion_fin || formatLatLng(locationB);
            }
        }

        if (points.A) {
            map.setCenter(points.A.location);
        }

        init().catch(function (error) {
            console.error(error);
            setStatus('No se pudo inicializar el editor de ruta: ' + (error && error.message ? error.message : 'error desconocido'));
        });
    }

    function initAll() {
        document.querySelectorAll('[data-route-editor]').forEach(initEditor);
    }

    document.addEventListener('urbanpaws:maps-ready', initAll);

    if (window.google && window.google.maps) {
        initAll();
    }
})();
