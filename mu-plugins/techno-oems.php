<?php
/**
 * Plugin Name: Techno Services Authorized OEM Partners Suite
 * Description: Upgrades all 7 OEM / Authorized Partner pages (1943, 1945, 1947, 1949, 1951, 1953, 1955) with interactive product lineups, technical specs, verified Techno Services references, and header visibility fixes.
 */

if (!defined('ABSPATH')) exit;

function ts_get_oem_pages() {
    $base = 'https://www.technoservicesengineering.com';
    return [
        1943 => [
            'slug' => 'grundfos', 'name' => 'Grundfos', 'accent' => '#31607D', 'accent_dark' => '#0c4a6e',
            'kicker' => 'Authorized Partner • Smart Pumping & IE5 Efficiency',
            'title' => 'Grundfos Smart Pumping Solutions',
            'subtitle' => 'World-leading IE5 permanent-magnet multistage pumps, constant-pressure hydro-pneumatic booster skids, and intelligent HVAC circulation systems—engineered, supplied, and serviced by Techno Services.',
            'badges' => ['IE5 Ultra-Premium Motors', 'Hydro-MPC Boosters', 'SS316 CR/CRN Multistage', 'BMS / Modbus / BACnet'],
            'kpis' => [['IE5', 'Permanent-Magnet Motor Efficiency'], ['35–45%', 'Power Saved vs Fixed-Speed'], ['ITC Sonar', '5-Star Hospitality Reference'], ['Infosys', 'IT Campus HVAC & PHE']],
            'lines' => [
                ['key' => 'hydro', 'tab' => 'Hydro-MPC Boosters', 'title' => 'Hydro MPC-E / Hydro Multi-E Constant Pressure Skids', 'desc' => 'Factory-assembled, VFD-controlled multi-pump booster stations delivering ±0.1 bar constant pressure across high-rise residential towers, luxury hotels, and hospitals.', 'bullets' => ['2 to 6 CR/CRE stainless steel pumps on SS316 manifolds', 'Automated cascade alternation, soft-ramp & dry-run protection', 'Direct BACnet / Modbus BMS integration'], 'link' => "$base/hydropneumatic-systems/"],
                ['key' => 'hvac', 'tab' => 'HVAC & Chiller Pumps', 'title' => 'TPE / NBE / NK Smart HVAC Circulation Pumps', 'desc' => 'Integrated-VFD inline and end-suction pumps built for variable primary flow chilled-water and condenser loops—preventing low Delta-T syndrome.', 'bullets' => ['Proportional pressure & Delta-T control modes', 'Up to 40% chiller-loop pumping energy reduction', 'Low-noise, low-vibration balanced hydraulics'], 'link' => "$base/hvac-pumps/"],
                ['key' => 'ro', 'tab' => 'CR / CRN Multistage', 'title' => 'CR / CRN Vertical Multistage Centrifugal Pumps', 'desc' => 'The industry benchmark for high-pressure RO feed, boiler feed, and industrial water transfer in AISI 304, AISI 316, and Titanium.', 'bullets' => ['Cartridge mechanical seals for rapid service', 'High-efficiency hydraulic stacks up to 40 bar', 'Seamless pairing with Ion Exchange RO/WTP skids'], 'link' => "$base/ro/"]
            ],
            'specs' => [
                ['Core Portfolio', 'Hydro-MPC Boosters, CR/CRN Multistage, TPE/NBE HVAC, Submersibles'],
                ['Motor Class', 'IE3 / IE4 / IE5 Integrated Frequency Converter (MGE)'],
                ['Wetted Metallurgy', 'AISI 304, AISI 316, Cast Iron (EN-GJL-200), Titanium'],
                ['Smart Controls', 'CU 352 Controller, GENIbus, Modbus RTU/TCP, BACnet'],
                ['Techno Services Scope', 'Case-Specific Sizing, Energy Audits, SITC, Genuine Spares & AMC']
            ],
            'refs' => [
                ['ITC Sonar, Kolkata', 'IE5 Smart Hydro-Pneumatic Pumping System'],
                ['Infosys Business Center, New Town', 'Integrated HVAC & PHE Pumping Infrastructure'],
                ['RPSG K12 School, Taratola', 'Unified HVAC, Fire-Fighting & PHE Pumping Suite'],
                ['Primarc Southwinds, Sonarpur', 'Centralised Hydro-Pneumatic Booster System']
            ]
        ],
        1945 => [
            'slug' => 'ion-exchange', 'name' => 'Ion Exchange', 'accent' => '#356B65', 'accent_dark' => '#064e3b',
            'kicker' => 'Authorized Partner • Total Water & Environment Management',
            'title' => 'Ion Exchange Water & Wastewater Systems',
            'subtitle' => 'India\'s premier water treatment technology—spanning potable WTPs, high-recovery RO plants, and 1,200+ KLD Sewage & Effluent Treatment Plants engineered from concept to commissioning by Techno Services.',
            'badges' => ['INDION® Resins & Membranes', 'WTP • RO • STP • ETP', '1,200+ KLD Executed', 'CPCB / NGT Compliant'],
            'kpis' => [['1,200 KLD', 'MES Panagarh STP Executed'], ['40 m³/hr', 'Hiland Greens WTP Executed'], ['10 m³/hr', 'Olympia Aqua Beaumont WTP'], ['Up to 85%', 'Water Recovery & Reuse']],
            'lines' => [
                ['key' => 'wtp', 'tab' => 'Potable WTP', 'title' => 'Multi-Stage Water Treatment & Softening Plants', 'desc' => 'Modular FRP and MSRL filtration trains removing iron, turbidity, color, odor, and hardness to meet strict IS 10500 drinking water norms.', 'bullets' => ['Capacities from 5 m³/hr to 200+ m³/hr', 'Iron removal, PSF, ACF & ion-exchange softening', 'Manual, multiport, or PLC pneumatic auto-backwash'], 'link' => "$base/wtp/"],
                ['key' => 'stp', 'tab' => 'STP & ETP', 'title' => 'Zero-Odor Sewage (STP) & Effluent Treatment (ETP)', 'desc' => 'MBBR, SBR, and MBR biological plants engineered to recycle 100% of wastewater for HVAC cooling towers, flushing, and landscaping.', 'bullets' => ['Packaged 10 KLD skids to 2,500+ KLD customized plants', 'Outlet BOD < 10 mg/L & TSS < 10 mg/L (NGT norms)', 'Proven 1,200 KLD Defence execution at MES Panagarh'], 'link' => "$base/etp-stp/"],
                ['key' => 'ro', 'tab' => 'RO & Process Water', 'title' => 'Industrial Reverse Osmosis & Demineralization', 'desc' => 'High-recovery brackish RO and DM plants for boiler feed, pharma, F&B, and commercial drinking water.', 'bullets' => ['Low-fouling TFC membranes & UF pre-treatment', 'Online TDS/pH/ORP instrumentation & CIP skids', 'INDION® specialty chemicals & antiscalants'], 'link' => "$base/ro/"]
            ],
            'specs' => [
                ['Core Portfolio', 'WTP, Industrial RO, Ultrafiltration (UF), MBBR/SBR/MBR STP, ETP'],
                ['Consumables & Media', 'INDION® Ion Exchange Resins, Membranes, Specialty Chemicals'],
                ['Vessel Options', 'FRP Composite, MSRL (Rubber Lined), MSEP, SS316'],
                ['Compliance', 'IS 10500 (Potable), CPCB / NGT Discharge Norms, IGBC / GRIHA'],
                ['Techno Services Scope', 'Water Lab Assay, Process Design, SITC, O&M & Chemical Supply']
            ],
            'refs' => [
                ['MES Panagarh (Defence)', '1,200 KLD Customized Sewage Treatment Plant (STP)'],
                ['Hiland Greens, Maheshtala', '40 m³/hr Multi-Tower Township Water Treatment Plant'],
                ['Olympia Real Estate (Aqua Beaumont)', '10 m³/hr Compact Urban Water Treatment Plant']
            ]
        ],
        1947 => [
            'slug' => 'aqua-machineries-pvt-ltd', 'name' => 'Aqua Machineries', 'accent' => '#264D66', 'accent_dark' => '#1E262D',
            'kicker' => 'Authorized Partner • Heavy-Duty Submersible & Dewatering',
            'title' => 'Aqua Machineries High-Head & HT Submersible Pumps',
            'subtitle' => 'Engineered for India\'s toughest open-cast mines, river intakes, and industrial sumps—featuring pontoon-mounted 650 HP HT submersibles and corrosion-proof metallurgy.',
            'badges' => ['Up to 650 HP HT (3.3/6.6 kV)', 'Mine De-Watering', 'Dead-Water River Salvage', 'Duplex / SS316 MOC'],
            'kpis' => [['650 HP', 'Tata Steel West Bokaro Unit'], ['NTPC', 'Bongaigaon Dead-Water Salvage'], ['350 m', 'High-Head Vertical Lift'], ['IP68', 'Continuous Submerged Duty']],
            'lines' => [
                ['key' => 'mine', 'tab' => 'HT Mine De-Watering', 'title' => 'Pontoon & Skid-Mounted HT Submersible Systems', 'desc' => 'High-voltage (3.3 kV / 6.6 kV) waterproof submersible pumping stations built to keep open-cast mines operational through peak monsoon inflows.', 'bullets' => ['Built-in winding RTDs, moisture sensors & dry-run interlocks', 'Duplex & Super Duplex metallurgy for acidic pit water', 'Modular floating pontoons with lifting davits'], 'link' => "$base/mine-de-watering/"],
                ['key' => 'intake', 'tab' => 'River Intake & Salvage', 'title' => 'External Intake-Well & Dead-Water Salvage Pumps', 'desc' => 'Specialized submersible pumps deployed outside intake wells to recover lean-season dead storage water for thermal power stations.', 'bullets' => ['Silt-tolerant hydraulics with hardened wear rings', 'Rapid deployment without civil cofferdam delays', 'Proven at NTPC Bongaigaon, Assam'], 'link' => "$base/intake/"],
                ['key' => 'process', 'tab' => 'Non-Clog & Sump', 'title' => 'Industrial Non-Clog, Sewage & Slurry Submersibles', 'desc' => 'Vortex and channel-impeller submersible pumps for steel plant scale pits, ETP sumps, and municipal storm-water drainage.', 'bullets' => ['Large free-passage solids handling', 'Dual SiC/SiC mechanical seals in oil bath', 'Auto-coupling guide-rail installation'], 'link' => "$base/pumping/"]
            ],
            'specs' => [
                ['Power Range', '5 HP to 650+ HP (LT 415V & HT 3.3 kV / 6.6 kV)'],
                ['Discharge Head', 'Up to 350 m TDH'],
                ['Metallurgy (MOC)', 'CI, WCB, SS316, CD4MCu, Duplex, High-Chrome Alloy'],
                ['Protection', 'IP68 Submersible, Thermal & Moisture Ingress Probes'],
                ['Techno Services Scope', 'Pontoon Fabrication, HT Panel Integration, SITC & Field Service']
            ],
            'refs' => [
                ['Tata Steel, West Bokaro', 'Pontoon-Mounted 650 HP HT Submersible Mine De-Watering System'],
                ['NTPC, Bongaigaon (Assam)', 'External Intake-Well Submersible Dead-Water Salvaging System']
            ]
        ],
        1949 => [
            'slug' => 'sam-turbo-industry-pvt-ltd', 'name' => 'SAM Turbo', 'accent' => '#b45309', 'accent_dark' => '#1E262D',
            'kicker' => 'Authorized Partner • Process, Slurry & River Intake Pumps',
            'title' => 'SAM Turbo Heavy-Duty Industrial & Slurry Pumps',
            'subtitle' => 'Precision-cast industrial process pumps, 27% high-chrome ash slurry pumps, and 485 HP barge-mounted river intake units trusted by NTPC, IOCL, and Jindal Power.',
            'badges' => ['27% High-Chrome Slurry', '485 HP Barge Intake', 'API / ISO Process Pumps', 'In-House Foundry'],
            'kpis' => [['485 HP', 'IOCL Guwahati Barge Intake'], ['NTPC Barh', 'Ash Handling Plant Skids'], ['Jindal Power', 'Ash Slurry Transfer Pumps'], ['650+ BHN', 'Abrasion-Resistant Wet Ends']],
            'lines' => [
                ['key' => 'slurry', 'tab' => 'Ash & Mineral Slurry', 'title' => 'Heavy-Duty High-Chrome & Rubber-Lined Slurry Pumps', 'desc' => 'Thick-section abrasive slurry pumps engineered for thermal power ash handling, coal washeries, and mineral tailings.', 'bullets' => ['27% High-Chrome (A05) or natural rubber liners', 'Expeller / packed gland / heavy-duty mechanical seals', 'Seamless pairing with Premium gearboxes & fluid couplings'], 'link' => "$base/slurry/"],
                ['key' => 'intake', 'tab' => 'Barge & Split-Case Intake', 'title' => 'High-Flow River Water & Refinery Intake Pumps', 'desc' => 'Horizontal split-case and vertical intake pumps engineered for continuous 24×7 raw water supply in refineries and power plants.', 'bullets' => ['Proven 485 HP barge-mounted intake at IOCL Guwahati', 'Silt-resistant SS410/Duplex impellers & wear rings', 'Double-suction balanced axial thrust design'], 'link' => "$base/intake/"],
                ['key' => 'process', 'tab' => 'Chemical & Process', 'title' => 'ISO 2858 / API 610 Chemical & Paper Stock Pumps', 'desc' => 'Back-pullout end-suction process pumps for corrosive chemicals, pulp & paper, and steel-mill descaling/cooling circuits.', 'bullets' => ['Available in SS316, Alloy-20, Hastelloy & Duplex', 'Heavy-duty oil-lubricated bearing frames', 'Interchangeable modular spare-parts architecture'], 'link' => "$base/industrial/"]
            ],
            'specs' => [
                ['Core Portfolio', 'Ash Slurry, Horizontal Split-Case, Chemical Process, Vertical Sump'],
                ['Capacity Range', '25 m³/hr to 12,000+ m³/hr'],
                ['Solids & SG Handling', 'Up to 1.8 SG abrasive slurries (65% solids by weight)'],
                ['Metallurgy', '27% High-Chrome, WCB, SS316, CD4MCu, Alloy-20, Rubber-Lined'],
                ['Techno Services Scope', 'Integrated Pump + Gearbox + Fluid Coupling + Motor Skids']
            ],
            'refs' => [
                ['IndianOil (IOCL), Guwahati', '485 HP Barge-Mounted River Water Intake System (SAM Turbo & Greaves)'],
                ['NTPC, Barh', 'Ash Handling Plant Pump with Gearbox, Fluid Coupling & Motor'],
                ['Jindal Power Ltd., Tamnar', 'High-Chrome Ash Slurry Transfer Pumps']
            ]
        ],
        1951 => [
            'slug' => 'premium', 'name' => 'Premium Transmission', 'accent' => '#d97706', 'accent_dark' => '#1E262D',
            'kicker' => 'Authorized Partner • Industrial Gearboxes & Fluid Couplings',
            'title' => 'Premium Transmission Gearboxes & Fluid Couplings',
            'subtitle' => 'High-torque Helical, Bevel-Helical, Planetary, and Worm gearboxes paired with hydrodynamic Fluid Couplings—engineered for ash handling, conveyors, crushers, and cooling towers.',
            'badges' => ['Helical & Bevel-Helical', 'Planetary & Worm', 'Fluid Couplings', 'AGMA / DIN Compliant'],
            'kpis' => [['98%', 'Helical Stage Efficiency'], ['Soft Start', 'Overload & Shock Protection'], ['NTPC Barh', 'Proven Coupling Execution'], ['100%', 'Genuine OEM Spares']],
            'lines' => [
                ['key' => 'helical', 'tab' => 'Helical & Bevel-Helical', 'title' => 'Case-Hardened Helical & Bevel-Helical Gearboxes', 'desc' => 'Precision profile-ground gears delivering high thermal ratings and quiet, continuous 24×7 operation in power, steel, and cement plants.', 'bullets' => ['Single, double, triple & quadruple reduction stages', 'High power-to-weight modular cast-iron housings', 'Horizontal, vertical & cooling-tower drive configurations'], 'link' => "$base/gear-box-worm-gear-box-helical-gear-box-planetary-gear-box-bevel-helical-gear-box-fluid-couplings/"],
                ['key' => 'fluid', 'tab' => 'Fluid Couplings', 'title' => 'Constant-Fill & Variable-Speed Scoop Fluid Couplings', 'desc' => 'Hydrodynamic couplings that allow motors to accelerate under no-load, absorbing shock torque and protecting conveyors and slurry pumps.', 'bullets' => ['Eliminates motor burnout during jammed-load starts', 'Load sharing across multi-motor conveyor drives', 'Proven on NTPC Barh ash slurry pump trains'], 'link' => "$base/gear-box-worm-gear-box-helical-gear-box-planetary-gear-box-bevel-helical-gear-box-fluid-couplings/"],
                ['key' => 'planetary', 'tab' => 'Planetary, Worm & Geared Motors', 'title' => 'Compact High-Torque Planetary & Worm Drives', 'desc' => 'Ultra-compact torque multiplication for clarifier drives, mixers, agitators, cranes, and bulk material feeders.', 'bullets' => ['Foot, flange & shaft-mounted options', 'Inline geared motors for WTP/STP aerators & mixers', 'Drop-in replacements for legacy industrial reducers'], 'link' => "$base/power-transmission/"]
            ],
            'specs' => [
                ['Gearbox Portfolio', 'Helical, Bevel-Helical, Planetary, Worm, Cooling Tower & Geared Motors'],
                ['Coupling Portfolio', 'Constant-Fill & Scoop-Controlled Variable-Speed Fluid Couplings'],
                ['Standards', 'DIN 3990 / AGMA 2001 Gear Design & Thermal Ratings'],
                ['Target Industries', 'Power, Steel, Mining, Cement, Water Treatment, Bulk Handling'],
                ['Techno Services Scope', 'Service-Factor Sizing, Baseplate Assembly, Alignment & OEM Spares']
            ],
            'refs' => [
                ['NTPC, Barh', 'Ash Handling Plant Gearbox & Fluid Coupling Integrated Pump Drives'],
                ['Core Industrial Plants (East & NE)', 'Heavy-Duty Conveyor, Crusher & WTP Agitator Drive Packages']
            ]
        ],
        1953 => [
            'slug' => 'marathon-motors', 'name' => 'WEG / Marathon Motors', 'accent' => '#31607D', 'accent_dark' => '#1E262D',
            'kicker' => 'Authorized Partner • HT & LT Industrial Electric Motors',
            'title' => 'Marathon Electric HT & LT Motors',
            'subtitle' => 'Rugged 3.3–11 kV High Tension motors and IE2/IE3/IE4 Low Tension safe-area & flameproof motors engineered for continuous heavy-industry duty.',
            'badges' => ['HT: 3.3 / 6.6 / 11 kV', 'LT: IE2 / IE3 / IE4', 'Flameproof Ex d', 'VPI Class F/H Insulation'],
            'kpis' => [['Up to 11 kV', 'HT Voltage Capability'], ['5,000+ kW', 'Heavy-Duty Power Envelope'], ['IP55+', 'Dust & Moisture Sealed'], ['CACA/CACW', 'Industrial Cooling Options']],
            'lines' => [
                ['key' => 'ht', 'tab' => 'HT Motors (3.3–11 kV)', 'title' => 'High-Tension Squirrel-Cage & Slip-Ring Motors', 'desc' => 'Custom-engineered HT motors for high-head intake pumps, mine de-watering, ID/FD fans, and cement mills.', 'bullets' => ['IC411 (TEFC), IC611 (CACA) & IC81W (CACW) cooling', 'Vacuum Pressure Impregnated (VPI) Class F insulation', 'Stator RTDs, bearing sensors & space heaters'], 'link' => "$base/ht-motor/"],
                ['key' => 'lt', 'tab' => 'LT Efficiency Motors', 'title' => 'TerraMAX® IE3 / IE4 Low-Tension Industrial Motors', 'desc' => 'Cast-iron frame IEC motors designed for 24×7 industrial reliability with lower temperature rise and rapid payback.', 'bullets' => ['IS 12615 / IEC 60034-30-1 certified efficiency', 'Inverter/VFD-duty winding insulation', 'Drop-in IEC 63 to 450 frame replacements'], 'link' => "$base/lt-motor/"],
                ['key' => 'haz', 'tab' => 'Flameproof & Special Duty', 'title' => 'Hazardous-Area (Ex d) & Crane/Smoke-Spill Motors', 'desc' => 'Certified flameproof motors for oil & gas refineries, petrochemical plants, coal mines, and commercial fire-smoke extraction.', 'bullets' => ['PESO / CIMFR certified for Gas Groups IIA, IIB & IIC', 'High-torque S3/S4 crane & hoist duty variants', '250°C / 300°C 2-hour smoke extraction ratings'], 'link' => "$base/power-transmission/"]
            ],
            'specs' => [
                ['HT Motor Range', '160 kW to 5,000+ kW (3.3 kV, 6.6 kV, 11 kV)'],
                ['LT Motor Range', '0.37 kW to 1,000 kW (415V / 690V, IE2/IE3/IE4)'],
                ['Enclosures', 'TEFC (IP55), Flameproof (Ex d), CACA, CACW'],
                ['Mounting', 'B3 Foot, B5 Flange, B35, V1 Vertical Flange'],
                ['Techno Services Scope', 'Motor-Pump Matching, VFD Pairing, Commissioning & Fleet Audits']
            ],
            'refs' => [
                ['Power, Steel & Oil/Gas Plants', 'HT & LT Industrial Drive Motors Paired with Pumping & Slurry Trains'],
                ['Commercial & Institutional MEP', 'IE3/IE4 HVAC, Fire-Pump & Smoke-Extraction Motor Supplies']
            ]
        ],
        1955 => [
            'slug' => 'bharat-bijlee', 'name' => 'Bharat Bijlee', 'accent' => '#31607D', 'accent_dark' => '#1E262D',
            'kicker' => 'Authorized Partner • Premium Motors & Industrial Drives',
            'title' => 'Bharat Bijlee Motors & SynchroVERT® IE4/IE5 Drives',
            'subtitle' => 'India\'s trusted electrical engineering pioneer—combining rugged IE2/IE3/IE4 motors, SynchroVERT® IE5 synchronous reluctance packages, and KEB VFD automation.',
            'badges' => ['SynchroVERT® IE4 / IE5', 'Flameproof Ex d', 'KEB VFD & Automation', 'IS 12615 Certified'],
            'kpis' => [['IE5', 'SynchroVERT® Efficiency'], ['0.12–1,000', 'kW LT Motor Range'], ['Ex d', 'Oil, Gas & Mining Certified'], ['VFD Ready', 'Matched Drive Packages']],
            'lines' => [
                ['key' => 'ie5', 'tab' => 'SynchroVERT® IE4/IE5', 'title' => 'Synchronous Reluctance & Permanent-Magnet Packages', 'desc' => 'Rare-earth-free IE4/IE5 motor + VFD packages delivering dramatic kWh reductions on centrifugal pumps, fans, and compressors.', 'bullets' => ['Cooler rotor operation extending bearing & grease life', 'Same IEC frame size as standard IE2/IE3 motors', 'Fast 12–18 month payback on 24×7 pumping loads'], 'link' => "$base/energy-audits/"],
                ['key' => 'lt', 'tab' => 'Standard & Flameproof LT', 'title' => 'Safe-Area IE2/IE3 & Flameproof (Ex d) Motors', 'desc' => 'Heavy-duty cast-iron motors engineered for Indian grid voltage variations, high ambient temperatures, and hazardous zones.', 'bullets' => ['Wide voltage band tolerance (415V ±10%)', 'Flameproof Ex d for refineries, chemical & mining zones', 'Inverter-grade enameled copper windings'], 'link' => "$base/lt-motor/"],
                ['key' => 'vfd', 'tab' => 'Drives & Automation', 'title' => 'Variable Frequency Drives & Soft Starters', 'desc' => 'Precision speed and torque control panels engineered by Techno Services for pumping, HVAC, and process automation.', 'bullets' => ['Eliminates inrush current spikes & water hammer', 'Built-in PID pressure/flow control loops', 'Seamless PLC / SCADA / BMS telemetry'], 'link' => "$base/automation/"]
            ],
            'specs' => [
                ['Motor Efficiency', 'IE2, IE3, IE4 & SynchroVERT® IE5 Packages'],
                ['Power Rating', '0.12 kW to 1,000 kW (2, 4, 6, 8 Pole)'],
                ['Special Variants', 'Flameproof (Ex d), Crane Duty, Roller Table, Textile, Smoke Spill'],
                ['Drives & Controls', 'Industrial VFDs, Servo Systems & Customized MCC/PLC Panels'],
                ['Techno Services Scope', 'Energy Audits, Drop-In IE4/IE5 Retrofits, VFD Panels & Spares']
            ],
            'refs' => [
                ['Industrial & Mining Facilities', 'Drop-In IE3/IE4 Motor Upgrades & Hazardous-Area Motor Supplies'],
                ['Commercial Pumping Retrofits', 'VFD + High-Efficiency Motor Packages Backed by Energy Audits']
            ]
        ]
    ];
}

// 1. Scoped CSS + Header Visibility Fix for All 7 OEM Pages
add_action('wp_head', function () {
    $oems = ts_get_oem_pages();
    if (!is_page(array_keys($oems))) return;
    $cur = $oems[get_queried_object_id()];
    $acc = $cur['accent'];
    $accd = $cur['accent_dark'];
    ?>
    <style>
        .site-header, .ast-primary-header-bar {
            background: rgba(255,255,255,0.98) !important;
            box-shadow: 0 2px 16px rgba(30, 38, 45,0.07) !important;
            position: relative !important;
            z-index: 60 !important;
        }
        .site-header *, .ast-primary-header-bar * { color: #1E262D !important; }
        .ts-nav-highlight > a { color: #356B65 !important; }
        .entry-header, .ast-single-post-title { display: none !important; }
        .ast-separate-container .ast-article-single,
        .ast-separate-container #primary { background: transparent !important; padding: 0 !important; margin: 0 auto !important; box-shadow: none !important; }

        .tso-wrap { --tso-acc: <?php echo esc_attr($acc); ?>; --tso-dark: <?php echo esc_attr($accd); ?>; max-width: 1220px; margin: 26px auto 64px; padding: 0 20px; font-family: inherit; color: #2A333B; box-sizing: border-box; }
        .tso-wrap * { box-sizing: border-box; }
        .tso-subnav { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; background: #fff; border: 1px solid #E5DFD5; border-radius: 14px; padding: 10px 14px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(30, 38, 45,0.04); }
        .tso-subnav-lbl { font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: #69665F; margin-right: 6px; padding: 0 6px; }
        .tso-pill { font-size: 13px; font-weight: 600; color: #3A3F44 !important; text-decoration: none !important; padding: 7px 14px; border-radius: 999px; background: #FAF8F4; border: 1px solid #E5DFD5; transition: all .2s; }
        .tso-pill:hover, .tso-pill.active { background: var(--tso-acc); color: #fff !important; border-color: var(--tso-acc); }

        .tso-hero {
            position: relative; overflow: hidden; border-radius: 22px; padding: 58px 44px; margin-bottom: 44px; color: #fff;
            background: linear-gradient(128deg, #0b1120 0%, var(--tso-dark) 56%, var(--tso-acc) 138%);
            box-shadow: 0 24px 60px rgba(30, 38, 45,0.19);
        }
        .tso-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.13; pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.22) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .tso-hero-inner { position: relative; z-index: 2; max-width: 880px; }
        .tso-kicker { text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px; font-weight: 800; color: #C9A472; margin-bottom: 12px; }
        .tso-hero h1 { font-size: clamp(30px, 4.2vw, 48px); font-weight: 800; line-height: 1.12; margin: 0 0 16px; color: #fff; letter-spacing: -0.025em; }
        .tso-hero p { font-size: 16.5px; line-height: 1.7; color: #E5DFD5; margin: 0 0 26px; max-width: 740px; }
        .tso-badges { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 28px; }
        .tso-hbadge { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px); color: #FAF8F4; font-size: 12.5px; font-weight: 600; padding: 6px 14px; border-radius: 999px; }

        .tso-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 52px; }
        .tso-kpi { background: #fff; border: 1px solid #E5DFD5; border-top: 4px solid var(--tso-acc); border-radius: 14px; padding: 22px; box-shadow: 0 6px 18px rgba(30, 38, 45,0.04); }
        .tso-kpi-val { font-size: 28px; font-weight: 800; color: #1E262D; line-height: 1.15; margin-bottom: 6px; }
        .tso-kpi-lbl { font-size: 13px; color: #69665F; font-weight: 600; }

        .tso-sec { margin-bottom: 56px; }
        .tso-sec-kicker { text-transform: uppercase; letter-spacing: 0.14em; font-size: 12px; font-weight: 800; color: var(--tso-acc); margin-bottom: 6px; }
        .tso-h2 { font-size: 30px; font-weight: 800; color: #1E262D; margin: 0 0 12px; letter-spacing: -0.02em; }
        .tso-lead { font-size: 15.5px; color: #515355; line-height: 1.7; max-width: 780px; margin: 0 0 24px; }

        .tso-line-panel { background: #fff; border: 1px solid #E5DFD5; border-left: 5px solid var(--tso-acc); border-radius: 16px; padding: 30px; box-shadow: 0 8px 24px rgba(30, 38, 45,0.05); }
        .tso-list { list-style: none; padding: 0; margin: 16px 0 24px; display: grid; gap: 10px; }
        .tso-list li { font-size: 14.5px; color: #3A3F44; padding-left: 24px; position: relative; }
        .tso-list li::before { content: "✓"; position: absolute; left: 0; color: var(--tso-acc); font-weight: 800; }

        .tso-split { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 24px; }
        .tso-panel { background: #fff; border: 1px solid #E5DFD5; border-radius: 16px; padding: 28px; box-shadow: 0 4px 16px rgba(30, 38, 45,0.04); }
        .tso-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tso-table td { padding: 12px 10px; border-bottom: 1px solid #F3EFE8; vertical-align: top; }
        .tso-table td:first-child { font-weight: 700; color: #1E262D; width: 38%; }
        .tso-table td:last-child { color: #515355; }
        .tso-ref-item { background: #FAF8F4; border: 1px solid #E5DFD5; border-left: 4px solid var(--tso-acc); border-radius: 10px; padding: 14px 16px; margin-bottom: 12px; }
        .tso-ref-item strong { display: block; color: #1E262D; font-size: 15px; margin-bottom: 3px; }
        .tso-ref-item span { font-size: 13.5px; color: #515355; }
    </style>
    <?php
}, 34);

// 2. Render Upgraded OEM Partner Page
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    $oems = ts_get_oem_pages();
    $pid = get_queried_object_id();
    if (!isset($oems[$pid])) return $content;

    $p = $oems[$pid];
    $base = 'https://www.technoservicesengineering.com';

    ob_start(); ?>
    <div class="tso-wrap">
        <!-- PARTNER QUICK-SWITCHER -->
        <nav class="tso-subnav" aria-label="Authorized OEM Partners">
            <span class="tso-subnav-lbl">Authorized Partners:</span>
            <?php foreach ($oems as $oid => $o): ?>
                <a href="<?php echo esc_url("$base/{$o['slug']}/"); ?>" class="tso-pill <?php echo ($oid === $pid) ? 'active' : ''; ?>">
                    <?php echo esc_html($o['name']); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- BLUEPRINT HERO -->
        <section class="tso-hero">
            <div class="tso-hero-inner">
                <div class="tso-kicker"><?php echo esc_html($p['kicker']); ?></div>
                <h1><?php echo esc_html($p['title']); ?></h1>
                <p><?php echo esc_html($p['subtitle']); ?></p>
                <div class="tso-badges">
                    <?php foreach ($p['badges'] as $b): ?>
                        <span class="tso-hbadge"><?php echo esc_html($b); ?></span>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <button type="button" class="ts-btn" style="background:var(--tso-acc);" onclick="tsOpenModal('OEM Quote & Datasheet: <?php echo esc_js($p['name']); ?>')">Request <?php echo esc_html($p['name']); ?> Quote →</button>
                    <button type="button" class="ts-btn ts-btn-outline" onclick="tsOpenModal('Genuine Spares / AMC: <?php echo esc_js($p['name']); ?>')">Order Genuine OEM Spares</button>
                </div>
            </div>
        </section>

        <!-- KPI STRIP -->
        <section class="tso-kpis">
            <?php foreach ($p['kpis'] as $k): ?>
                <div class="tso-kpi">
                    <div class="tso-kpi-val"><?php echo esc_html($k[0]); ?></div>
                    <div class="tso-kpi-lbl"><?php echo esc_html($k[1]); ?></div>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- INTERACTIVE PRODUCT LINEUP TABS -->
        <section class="tso-sec">
            <div class="tso-sec-kicker">Authorized Product Portfolio</div>
            <h2 class="tso-h2">Explore <?php echo esc_html($p['name']); ?> Engineering Lines</h2>
            <p class="tso-lead">Switch between product families below to inspect key engineering advantages and submit your case-specific requirement.</p>

            <div class="ts-tabs" data-ts-tab-group="oem-lines">
                <?php foreach ($p['lines'] as $idx => $ln): ?>
                    <button type="button" class="ts-tab <?php echo $idx === 0 ? 'active' : ''; ?>" data-tab="<?php echo esc_attr($ln['key']); ?>">
                        <?php echo esc_html($ln['tab']); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div data-ts-tab-panels="oem-lines">
                <?php foreach ($p['lines'] as $idx => $ln): ?>
                    <div class="tso-line-panel <?php echo $idx > 0 ? 'ts-hidden' : ''; ?>" data-panel="<?php echo esc_attr($ln['key']); ?>">
                        <h3 style="font-size:23px;margin:0 0 10px;color:#1E262D;"><?php echo esc_html($ln['title']); ?></h3>
                        <p style="font-size:15px;color:#515355;line-height:1.65;margin:0;"><?php echo esc_html($ln['desc']); ?></p>
                        <ul class="tso-list">
                            <?php foreach ($ln['bullets'] as $bl): ?>
                                <li><?php echo esc_html($bl); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div style="display:flex;flex-wrap:wrap;gap:10px;">
                            <a href="<?php echo esc_url($ln['link']); ?>" class="ts-btn" style="background:var(--tso-acc);">Explore Application &amp; Request Sizing →</a>
                            <button type="button" class="ts-btn ts-btn-ghost" onclick="tsOpenModal('Datasheet Request: <?php echo esc_js($p['name'] . ' — ' . $ln['tab']); ?>')">Request Technical Datasheet</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SPECS + VERIFIED INSTALLATIONS -->
        <section class="tso-sec tso-split">
            <div class="tso-panel">
                <div class="tso-sec-kicker">Technical Envelope</div>
                <h2 class="tso-h2" style="font-size:24px;"><?php echo esc_html($p['name']); ?> Specifications</h2>
                <table class="tso-table">
                    <?php foreach ($p['specs'] as $sp): ?>
                        <tr><td><?php echo esc_html($sp[0]); ?></td><td><?php echo esc_html($sp[1]); ?></td></tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="tso-panel" style="display:flex;flex-direction:column;">
                <div class="tso-sec-kicker">Executed by Techno Services</div>
                <h2 class="tso-h2" style="font-size:24px;">Verified Field References</h2>
                <?php foreach ($p['refs'] as $rf): ?>
                    <div class="tso-ref-item">
                        <strong><?php echo esc_html($rf[0]); ?></strong>
                        <span><?php echo esc_html($rf[1]); ?></span>
                    </div>
                <?php endforeach; ?>
                <div style="margin-top:auto;padding-top:12px;display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="<?php echo esc_url("$base/projects/"); ?>" class="ts-btn" style="background:var(--tso-acc);">View All Executed Projects →</a>
                    <button type="button" class="ts-btn ts-btn-ghost" onclick="tsOpenModal('Authorized OEM Enquiry: <?php echo esc_js($p['name']); ?>')">Talk to OEM Specialist</button>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}, 99);
