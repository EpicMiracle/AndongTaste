// js/map.js

document.addEventListener('DOMContentLoaded', function () {
    var mapContainer = document.getElementById('map'); 
    
    var mapOption = { 
        center: new kakao.maps.LatLng(36.5682, 128.7297), // 기본 중심 좌표 (안동시청)
        level: 5 
    };

    var map = new kakao.maps.Map(mapContainer, mapOption);

    // URL에서 검색어 가져오기
    const urlParams = new URLSearchParams(window.location.search);
    const searchQuery = urlParams.get('search');

    // fetch URL 구성
    let fetchUrl = '/AndongTaste/map_data.php';
    if (searchQuery) {
        fetchUrl += '?search=' + encodeURIComponent(searchQuery);
    }

    // --- 마커 표시 로직 ---
    fetch(fetchUrl)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Error fetching map data:', data.error);
                return;
            }
            
            // 마커들을 관리할 배열
            var markers = [];

            // 데이터가 없는 경우, 지도를 기본 위치로 유지
            if (data.length === 0) {
                 // 검색 결과가 없을 때 특별한 처리를 하고 싶다면 여기에 추가
                return; 
            }
            
            // 모든 마커를 포함할 수 있는 Bounds 객체 생성
            var bounds = new kakao.maps.LatLngBounds();

            data.forEach(function(restaurant) {
                // 마커가 표시될 위치를 생성합니다 
                var markerPosition  = new kakao.maps.LatLng(restaurant.lat, restaurant.lng); 

                // 마커를 생성합니다
                var marker = new kakao.maps.Marker({
                    position: markerPosition
                });

                // 마커가 지도 위에 표시되도록 설정합니다
                marker.setMap(map);

                // 정보창(인포윈도우)에 표시할 내용
                var iwContent = `<div style="padding:5px; font-size:12px;">
                                  <strong><a href="/AndongTaste/review/list.php?restaurant_id=${restaurant.restaurant_id}" target="_blank">${restaurant.name}</a></strong>
                               </div>`;
                
                // 정보창을 생성합니다
                var infowindow = new kakao.maps.InfoWindow({
                    content : iwContent
                });

                // 마커에 클릭 이벤트를 등록합니다
                kakao.maps.event.addListener(marker, 'click', function() {
                    infowindow.open(map, marker);
                });
                
                // Bounds 객체에 현재 마커의 좌표를 추가합니다
                bounds.extend(markerPosition);
            });

            // 모든 마커가 보이도록 지도의 중심과 레벨을 조정합니다
            map.setBounds(bounds);
        });

    // 지도 타입 컨트롤과 줌 컨트롤 추가
    var mapTypeControl = new kakao.maps.MapTypeControl();
    map.addControl(mapTypeControl, kakao.maps.ControlPosition.TOPRIGHT);
    var zoomControl = new kakao.maps.ZoomControl();
    map.addControl(zoomControl, kakao.maps.ControlPosition.RIGHT);
});
