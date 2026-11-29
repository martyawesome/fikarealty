document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('listing-form');

    const provinceSelect = document.getElementById('province');
    const citySelect = document.getElementById('city');
    const barangaySelect = document.getElementById('barangay');
    const subdVillageSelect = document.getElementById('subd_village');

    // Retrieve targets (supports Blade inline or data-attributes)
    const targetProvince = form ? form.dataset.province : '';
    const targetCity = form ? form.dataset.city : '';
    const targetBarangay = form ? form.dataset.barangay : '';
    const targetSubd = form ? form.dataset.subd : '';

    const phLocations = {
        "Rizal": {
            "Cainta": {
                "San Andres": ["Greenwoods Executive Village", "Sunrise Villas Subdvision", "Brookside Hills Subdvision", "Summergreen Executive Village", "Midtown Village",
                    "Ametta Residences", "Homeville Royale Subdivision", "Madera Homes", "Madonna Homes", "Laneville Subdivision", "Felix (Municipal) Subdivision",
                    "St. Christopher Subdivision", "Jaoville Subdivision", "Teachers Village", "Berlin Homes"],
                "San Isidro": ["Brookside Hills Subdvision", "Cainta Greenpark Village", "Karangalan Village", "Vista Verde Executive Village", "Valley Golf Subdivision", "Sitio Balanti", "Sitio Halang Residential Clusters"],
                "San Juan": ["Greenwoods Executive Village", "Cainta Greenland Executive Village", "Apple Village", "Birmingham Place", "Youngstown Village",
                    "L. Santos Subdivision", "St. Anthony Subdivision", "Ortigas Royale"],
                "Santo Domingo": ["Marick Subdivision", "Villarica Subdivision", "Frostbulan Village"],
                "Sto. Niño": ["St. Dominic Subdivision", "Mabuhay Homes", "Sunrise Executive Subdivision", "Brookside Hill Subdvision", "Esla Urban Homes", "Gruar Subdivision", "Sunnyvale Subdivision"],
                "San Roque": ["New Saint Francis Village", "Monte Vista Subdivision", "Summergreen Executive Village"]
            },
            "Antipolo": {
                "Bagong Nayon": ["Cogeo Village", "Bagong Nayon", "Northville Subdivision"],
                "Beverly Hills": ["Beverly Hills Subdvision"],
                "Dela Paz": ["Victoria Valley Subdivision", "Bankers Village", "Loremar Homes", "Milagrosa Homes", "Summerville Subdivision", "Maris Townhomes"],
                "Mambugan": ["Francisville Subdivision", "Far East Asia Village", "Agnesville Subdivision", "Josefina Subdivision", "Siruna Village", "Lourdes Subdivision"],
                "Mayamot": ["Kingsville Executive Village", "Golden Meadows Executive Village", "Green Heights Subdivision", "Town & Country Hills",
                    "Broadway Pines Executive Village", "Maries Village", "Orovista Subdivision"],
                "Muntindilaw": ["Sunrise Alexa Subdivision", "Valley Golf Subdivision", "Fairmount Hills", "Valley View Executive Village"],
                "San Isidro": ["Greenland Antipolo Executive Village", "Forest Ridge", "Terraza de Antipolo", "Antipolo Residences", "M.H. Del Pilar Estates"],
                "Sta. Cruz": ["Pagrai Hills Subdivision", "Peñafrancia Hills Subdivision", "Villa Leyva Subdivision"],
                "Calawis": [""],
                "Cupang": ["Sun Valley Estates", "Forest Hills Golf and Country Club Estates", "Palmera Woodlands Subdivision", "Ponte Verde Subdivision",
                    "Panorama Hills Subdivision"],
                "Dalig": ["Maia Alta", "Mille Luce", "Mira Valley", "Crestview Subdivision", "Sampaguita Village"],
                "Inarawan": ["Town & Country Executive Village", "Sub-Urban Village"],
                "San Jose": ["Eastland Heights", "Robinsons Homes East", "Saint Judith Hills", "Parkridge Estate", "San Jose Estates", "La Colina Subdivision"],
                "San Juan": ["Camella Sierra Metro East", "Parkhills Executive Village", "Pines City Executive Village"],
                "San Luis": ["Peace Village", "Verde Heights", "San Luis Executive Village"],
                "San Roque": ["Vermont Park Executive Village", "Vermont Royale Executive Village", "Blue Mountains Commercial and Residential Estates",
                    "Grand Heights Subdivision", "Carolina Village", "Bentley Park Subdivision"]
            },
            "Taytay": {
                "Dolores": ["Amarilyo Crest (Havila)", "Highlands Pointe (Havila)", "Manor Ridge (Havila)", "Anila Park Residences (Havila)", "Mission Hills (Havila)",
                    "Maharlika Hills Subdivision", "Palmera Hills 6", "Melendres Life Homes Subdivision", "Noels Village", "Blooming Hills Subdivision",
                    "Golden City Subdivision", "Beverly Hills Subdivision"],
                "San Juan": ["Monteverde Royale Executive Estate", "Glenwood Park Subdivision", "El Monteverde Subdivision", "Havila Township Enclaves", "Villa Montserrat",
                    "Rosaria Village", "San Juan Floodway Residential Enclaves / Settlements"],
                "Muzon": ["Monteverde Royale Subdivision", "Muzon Hills Subdivision", "Pine Grove Townhomes", "The Hive Residences", "Coastal / Highway Residential Communities"],
                "San Isidro": ["Valley View Executive Villages", "Ridgemont Subdivision", "Greenwoods Executive Village", "Palmera Hills", "Gregoria Heights Subdivision",
                    "Saint Anthony Subdivision", "Saint Michael Subdivision", "Grand Monaco Hills", "Modan Lofts Ortigas Hills", "Alta Monte Subdivision"],
                "Santa Ana": ["Greenwoods Executive Village", "Dela Rosa Subdivision", "Lupang Mitra Residential Enclave", "Santa Ana Riverside / Floodway Enclaves"]
            }
        },
        "Metro Manila": {
            "Pasig": {
                "Ugong": ["Valle Verde 1", "Valle Verde 2", "Valle Verde 3", "Valle Verde 4", "Valle Verde 5", "Valle Verde 6", "The Grove"],
                "San Antonio": ["San Antonio Village", "Ortigas Center Residential Enclaves"],
                "Kapitolyo": ["Capitol 8 Subdivision", "Brixton Residences", "Kawilihan Village"],
                "Bagong Ilog": ["Flores Village", "Vargas Subdivision", "Metroville Subdivision", "Pasig Greenpark Village"],
                "Kalawaan": ["Dolmar Subdivision", "PAR Subdivision", "Villa Bernardo", "Villa Munsod", "Dreamville Subdivision"],
                "Manggahan": ["Karangalan Village", "Ciudad Grande Executive Villas", "Metroville Subdivision", "Pasig Greenpark Village", "Circulo Verde", "Napico Community"],
                "Dela Paz": ["Pasig Greenpark Village", "Christine Village", "Emerald Valley Homes", "Octagon Estate Subdivision", "Dream Homes Subdivision",
                    "Chasons Southville Executive Homes", "Bartville Subdivision", "Marville Subdivision"],
                "Maybunga": ["Parkwood Greens Executive Village", "Pasig Greenland Village", "Doña Juana Subdivision", "Stella Maris Subdivision"],
                "Sta. Lucia": ["De Castro Subdivision", "Country Side Village", "Marietta-Romeo Village", "Riverside Village", "Sta. Lucia GSIS Village", "Rosario GSIS Village"],
                "Santolan": ["Tierra Verde Executive Village", "Doña Aurora Executive Village", "Buen Mar Subdivision", "Carlaville Subdivision", "Belen Santos Subdivision",
                    "Felimon Agapito Subdivision", "Maria Soledad Subdivision"],
                "San Miguel": ["Camella Cerritos East", "Villa Santa Ana", "Eusebio Homes", "Isla Homes"],
                "Pinagbuhatan": ["Greenwoods Executive Village", "Cristina Homes", "Villa Eusebio", "Nagpayong Residential Subdivisions"],
                "Rosario": ["Rosario Village", "Hampton Gardens", "Marietta-Romeo Village"]
            },
            "Quezon City": {
                "Bahay-Toro": [
                    "Congressional Village",
                    "Carmel 1 Subdivision",
                    "Carmel 2 Subdivision",
                    "Carmel 3 Subdivision",
                    "Toro Hills Subdivision",
                    "Brisas del Mar",
                    "Project 8 Residential Sector"
                ],
                "Phil-Am": [
                    "Philam Homes / Philam Life Village"
                ],
                "West-Triangle": [
                    "West Triangle Subdivision"
                ],
                "Santa-Cruz": [
                    "Heroes Hill Subdivision"
                ],
                "Project-6": [
                    "Project 6 Residential Sector"
                ],
                "Veterans-Village": [
                    "Project 7 Residential Enclave"
                ],
                "Bungad": [
                    "San Francisco del Monte Gated Enclaves",
                    "West Avenue Townhomes"
                ],
                "Damar": [
                    "Damar Village"
                ],
                "Katipunan": [
                    "Muñoz Residential Pockets & Townhouses"
                ],
                "Siena": [
                    "Santa Mesa Heights Executive Residences"
                ],
                "Lourdes": [
                    "Santa Mesa Heights Gated Enclaves"
                ],
                "Batasan-Hills": [
                    "Filinvest Heights 1",
                    "Filinvest Heights 2",
                    "Vista Real Classica",
                    "Vista Real Executive Village",
                    "Filheights Subdivision",
                    "San Mateo Heights",
                    "Violago Homes",
                    "Sunnyside Heights",
                    "North View I Subdivision",
                    "North View II Subdivision"
                ],
                "Commonwealth": [
                    "Don Jose Heights",
                    "Doña Carmen Subdivision",
                    "Ideal Subdivision",
                    "Martan Village",
                    "Commonwealth Heights"
                ],
                "Holy-Spirit": [
                    "Don Antonio Heights",
                    "Don Antonio Royale",
                    "Holy Spirit Subdivision",
                    "BF Homes Quezon City",
                    "Samaka Village"
                ],
                "Bagong-Silangan": [
                    "Violago Homes Parkwoods",
                    "San Antonio Homes"
                ],
                "Payatas": [
                    "Empire Subdivision",
                    "Payatas Estate Residential Blocks"
                ],
                "Ugong-Norte": [
                    "Corinthian Gardens",
                    "Greenmeadows Executive Village",
                    "Acropolis Greens / Acropolis Subdivision",
                    "Metropoli Residenza"
                ],
                "White-Plains": [
                    "White Plains Subdivision"
                ],
                "St-Ignatius": [
                    "St. Ignatius Village"
                ],
                "Loyola-Heights": [
                    "La Vista Subdivision",
                    "Xavierville Subdivision Phase 1",
                    "Xavierville Subdivision Phase 2",
                    "Xavierville Subdivision Phase 3",
                    "Loyola Grand Villas",
                    "Varsity Hills"
                ],
                "Blue-Ridge-A": [
                    "Blue Ridge Subdivision Phase A"
                ],
                "Blue-Ridge-B": [
                    "Blue Ridge Subdivision Phase B"
                ],
                "Matandang-Balara": [
                    "Ayala Heights",
                    "Ayala Hillside Estates",
                    "Capitol Hills Subdivision",
                    "Tivoli Royale Executive Village",
                    "Vista Real Executive Village (Border Phase)"
                ],
                "Pansol": [
                    "Alta Vista Village",
                    "Pansol Residential Enclaves"
                ],
                "Bagumbayan": [
                    "Circulo Verde Townhomes & Enclave"
                ],
                "Socorro": [
                    "Cubao Gated Townhouses & Compounds"
                ],
                "Mariana": [
                    "New Manila Mansions & Historic Estates",
                    "Rolling Hills Subdivision"
                ],
                "Horseshoe": [
                    "Horseshoe Village"
                ],
                "Valencia": [
                    "Valencia Hills",
                    "205 Santolan Enclave"
                ],
                "Laging-Handa": [
                    "Scout Area Townhouses & Executive Enclaves"
                ],
                "South-Triangle": [
                    "South Triangle Gated Blocks & Compounds"
                ],
                "Fairview": [
                    "West Fairview Subdivision",
                    "Fairview Park Subdivision",
                    "Austin Ville"
                ],
                "North-Fairview": [
                    "North Fairview Park Subdivision",
                    "SSS North Fairview Homes"
                ],
                "Greater-Lagro": [
                    "Lagro Subdivision",
                    "Hilltop Subdivision"
                ],
                "Pasong-Putik-Proper": [
                    "Casa Milan Neopolitan",
                    "Geneva Garden Neopolitan VII",
                    "Maligaya Park Subdivision",
                    "Neopolitan Subdivisions (Phases 1-6)"
                ],
                "Kaligayahan": [
                    "Zabarte Subdivision",
                    "Kingspoint Subdivision",
                    "Greenfields 1 Subdivision",
                    "Greenfields 2 Subdivision",
                    "Greenfields 3 Subdivision"
                ],
                "San-Bartolome": [
                    "California Village",
                    "Doña Faustina Village",
                    "Holy Cross Subdivision"
                ],
                "San-Agustin": [
                    "Millionaires Village",
                    "Susano Heights"
                ],
                "Sta-Lucia": [
                    "Amparo Subdivision",
                    "Villa Nova Subdivision"
                ],
                "Gulod": [
                    "Forest Hills Subdivision",
                    "Jordan Plains Subdivision"
                ],
                "Tandang-Sora": [
                    "Tierra Pura Subdivision",
                    "Tierra Bella Subdivision",
                    "Town & Country Gardenville",
                    "Gloria 1 Subdivision",
                    "Gloria 2 Subdivision",
                    "Gloria 3 Subdivision",
                    "Gloria 4 Subdivision",
                    "Gloria 5 Subdivision",
                    "Elephant Hills Subdivision",
                    "Sanville Subdivision",
                    "Cenacle Homes"
                ],
                "Culiat": [
                    "New Intramuros Village",
                    "Union Village",
                    "Palmera Homes",
                    "Kawayan Village",
                    "Tierra Verde Subdivision"
                ],
                "Pasong-Tamo": [
                    "Mapayapa Village 1",
                    "Mapayapa Village 2",
                    "Mapayapa Village 3",
                    "Fern Village / Fernwood Sector",
                    "Pingkian Village"
                ],
                "Sauyo": [
                    "Greenview Executive Village",
                    "Greenview Royale",
                    "Richland 1 Subdivision",
                    "Richland 2 Subdivision",
                    "Centerville Subdivision",
                    "Don Enrique Heights"
                ],
                "Sangandaan": [
                    "GSIS Village",
                    "Project 8 Extension Subdivisions"
                ],
                "Baesa": [
                    "Rivera Village",
                    "Baesa Townhomes & Compounds"
                ]
            }
        }
    };

    // Case-insensitive & whitespace-safe value setter
    function setSelectValue(selectElement, targetValue) {
        if (!targetValue) return;
        const cleanTarget = String(targetValue).trim().toLowerCase();
        for (let option of selectElement.options) {
            if (option.value.trim().toLowerCase() === cleanTarget) {
                selectElement.value = option.value;
                return;
            }
        }
    }

    function populateProvinces() {
        provinceSelect.innerHTML = '<option value="">Select Province</option>';
        Object.keys(phLocations).sort().forEach(province => {
            provinceSelect.innerHTML += `<option value="${province}">${province}</option>`;
        });
        setSelectValue(provinceSelect, targetProvince);
    }

    function populateCities(provinceName) {
        citySelect.innerHTML = '<option value="">Select City / Municipality</option>';
        citySelect.disabled = true;
        barangaySelect.innerHTML = '<option value="">Select City First</option>';
        barangaySelect.disabled = true;
        subdVillageSelect.innerHTML = '<option value="">Select Subdivision (Optional)</option><option value="None">None / Standalone Property</option>';
        subdVillageSelect.disabled = true;

        // Find matching key case-insensitively
        const matchedProvince = Object.keys(phLocations).find(p => p.toLowerCase() === provinceName.trim().toLowerCase());

        if (matchedProvince && phLocations[matchedProvince]) {
            Object.keys(phLocations[matchedProvince]).sort().forEach(city => {
                citySelect.innerHTML += `<option value="${city}">${city}</option>`;
            });
            citySelect.disabled = false;
            setSelectValue(citySelect, targetCity);
        }
    }

    function populateBarangays(provinceName, cityName) {
        barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
        barangaySelect.disabled = true;
        subdVillageSelect.innerHTML = '<option value="">Select Subdivision (Optional)</option><option value="None">None / Standalone Property</option>';
        subdVillageSelect.disabled = true;

        const matchedProvince = Object.keys(phLocations).find(p => p.toLowerCase() === provinceName.trim().toLowerCase());
        if (!matchedProvince) return;

        const matchedCity = Object.keys(phLocations[matchedProvince]).find(c => c.toLowerCase() === cityName.trim().toLowerCase());

        if (matchedCity && phLocations[matchedProvince][matchedCity]) {
            Object.keys(phLocations[matchedProvince][matchedCity]).sort().forEach(barangay => {
                barangaySelect.innerHTML += `<option value="${barangay}">${barangay}</option>`;
            });
            barangaySelect.disabled = false;
            setSelectValue(barangaySelect, targetBarangay);
        }
    }

    function populateSubdivisions(provinceName, cityName, barangayName) {
        subdVillageSelect.innerHTML = '<option value="">Select Subdivision (Optional)</option>';
        subdVillageSelect.innerHTML += '<option value="None">None / Standalone Property</option>';
        subdVillageSelect.disabled = true;

        const matchedProvince = Object.keys(phLocations).find(p => p.toLowerCase() === provinceName.trim().toLowerCase());
        if (!matchedProvince) return;
        const matchedCity = Object.keys(phLocations[matchedProvince]).find(c => c.toLowerCase() === cityName.trim().toLowerCase());
        if (!matchedCity) return;
        const matchedBarangay = Object.keys(phLocations[matchedProvince][matchedCity]).find(b => b.toLowerCase() === barangayName.trim().toLowerCase());

        if (matchedBarangay) {
            const subdivisions = phLocations[matchedProvince][matchedCity][matchedBarangay];
            if (subdivisions && subdivisions.length > 0) {
                subdivisions.sort().forEach(subd => {
                    subdVillageSelect.innerHTML += `<option value="${subd}">${subd}</option>`;
                });
                subdVillageSelect.disabled = false;
                setSelectValue(subdVillageSelect, targetSubd);
            }
        }
    }

    // Event listeners
    provinceSelect.addEventListener('change', function () {
        populateCities(this.value);
    });

    citySelect.addEventListener('change', function () {
        populateBarangays(provinceSelect.value, this.value);
    });

    barangaySelect.addEventListener('change', function () {
        populateSubdivisions(provinceSelect.value, citySelect.value, this.value);
    });

    // Initial Execution Chain
    populateProvinces();
    if (targetProvince) {
        populateCities(targetProvince);
        if (targetCity) {
            populateBarangays(targetProvince, targetCity);
            if (targetBarangay) {
                populateSubdivisions(targetProvince, targetCity, targetBarangay);
            }
        }
    }
});

