<?php
/**
 * Plugin Name: Techno Services Applications Suite (Agency-Grade)
 * Description: Populates all 16 Applications dropdown & sub-dropdown pages with interactive engineering calculators, clickable process schematics, spec matrices, real case references, and header visibility fixes.
 */

if (!defined('ABSPATH')) exit;

function ts_get_application_pages() {
    return [
        // ================= PUMPING VERTICAL =================
        1895 => [
            'group' => 'pumping', 'is_hub' => true, 'accent' => '#31607D', 'accent_dark' => '#0c4a6e',
            'kicker' => 'Core Engineering Vertical • Pumping Systems',
            'title' => 'Industrial & Commercial Pumping Solutions',
            'subtitle' => 'From 650 HP HT mine de-watering and 485 HP barge-mounted river intakes to whisper-quiet IE5 hydro-pneumatic boosters—engineered end-to-end for zero-cavitation reliability.',
            'badges' => ['Flow: 5 – 15,000 m³/hr', 'Head: Up to 450 m', 'SITC & Lifecycle O&M', 'Grundfos • SAM Turbo • Aqua'],
            'kpis' => [['650 HP', 'Max Single HT Submersible Executed'], ['485 HP', 'Barge-Mounted Intake Reference'], ['Up to 38%', 'Energy Saved via IE5/VFD'], ['40+ Yrs', 'Hydraulic Design Expertise']],
            'stages' => [
                ['01', 'Hydraulic Audit & Sizing', 'NPSH margin verification, TDH curve modeling, and fluid specific-gravity profiling before equipment selection.'],
                ['02', 'OEM Hardware Engineering', 'Matched pumps, motors, baseframes, and metallurgy sourced directly from Grundfos, SAM Turbo, and Aqua Machineries.'],
                ['03', 'VFD & Smart Automation', 'PLC/SCADA pressure-loop control, dry-run protection, and soft-starting to eliminate water hammer.'],
                ['04', 'Commissioning & AMC', 'Laser shaft alignment, vibration trials, and preventive lifecycle maintenance from Kolkata & Guwahati.']
            ],
            'specs' => [
                ['Hydraulic Range', '5 m³/hr to 15,000 m³/hr (Custom Engineered)'],
                ['Discharge Head', '10 m to 450 m TDH across single & multistage units'],
                ['Metallurgy (MOC)', 'CI, WCB, SS316, Duplex, CD4MCu, High-Chrome Alloy'],
                ['Authorized OEMs', 'Grundfos, SAM Turbo, Aqua Machineries'],
                ['Compliance', 'ISO 9906, API 610 (select lines), IE3 / IE5 Motor Norms']
            ],
            'ref' => ['client' => 'Tata Steel (West Bokaro) & IOCL (Guwahati)', 'detail' => '650 HP pontoon-mounted HT submersible de-watering & 485 HP barge-mounted river intake systems.'],
            'oems' => ['Grundfos' => '/grundfos/', 'SAM Turbo' => '/sam-turbo-industry-pvt-ltd/', 'Aqua Machineries' => '/aqua-machineries-pvt-ltd/']
        ],
        1904 => [
            'group' => 'pumping', 'accent' => '#31607D', 'accent_dark' => '#0c4a6e',
            'kicker' => 'Pumping Applications • Raw Water Intake',
            'title' => 'River & Raw Water Intake Pumping Systems',
            'subtitle' => 'Heavy-duty vertical turbine, pontoon, and barge-mounted intake stations engineered to handle seasonal water-level swings, silt loads, and continuous 24×7 plant feed.',
            'badges' => ['Barge & Pontoon Mounted', 'Silt-Resistant Metallurgy', 'High-Flow Vertical Turbine', 'SAM Turbo • Aqua'],
            'kpis' => [['485 HP', 'IOCL Guwahati Barge Intake'], ['24×7', 'Continuous Raw Water Duty'], ['±12 m', 'Seasonal River Level Tolerance'], ['High-Cr', 'Abrasion-Resistant Wear Rings']],
            'stages' => [
                ['01', 'Intake Screening & Suction', 'Coarse trash racks and low-velocity suction bells engineered to prevent vortexing and debris ingestion.'],
                ['02', 'Barge / Jackwell Mounting', 'Custom structural pontoons or concrete jackwells built for monsoon flood-level variations.'],
                ['03', 'Prime Mover & Transmission', 'HT/LT motors or diesel prime movers coupled via heavy-duty gearboxes and flexible couplings.'],
                ['04', 'Surge & Pipeline Delivery', 'Non-return valves, air release assemblies, and surge tanks protecting long-distance raw water mains.']
            ],
            'specs' => [
                ['Pump Configurations', 'Vertical Turbine (VT), Split-Case, Pontoon Submersible'],
                ['Capacity Range', '100 m³/hr to 12,000 m³/hr'],
                ['Solids & Silt Handling', 'Hardened SS410/Duplex impellers & renewable wear rings'],
                ['Drive Options', 'HT Electric Motors (6.6kV/11kV), LT Motors, Diesel Engines'],
                ['Flagship Reference', 'IOCL Guwahati — 485 HP Barge-Mounted Intake (SAM Turbo & Greaves)']
            ],
            'ref' => ['client' => 'Indian Oil Corporation Ltd. (IOCL), Guwahati', 'detail' => 'Custom-engineered 485 HP barge-mounted river water intake pumping station delivered with SAM Turbo & Greaves.'],
            'oems' => ['SAM Turbo' => '/sam-turbo-industry-pvt-ltd/', 'Aqua Machineries' => '/aqua-machineries-pvt-ltd/']
        ],
        1906 => [
            'group' => 'pumping', 'accent' => '#264D66', 'accent_dark' => '#1E262D',
            'kicker' => 'Pumping Applications • Abrasive Media',
            'title' => 'Heavy-Duty Slurry & Ash Handling Pumps',
            'subtitle' => 'Built for power plants, steel mills, and mineral processing—delivering maximum wear life against high-density, abrasive, and corrosive slurries.',
            'badges' => ['High-Chrome 27% Cr', 'Rubber-Lined Options', 'Ash & Tailings Duty', 'SAM Turbo'],
            'kpis' => [['650+ BHN', 'High-Chrome Impeller Hardness'], ['Up to 65%', 'Solids Concentration by Weight'], ['NTPC Barh', 'Proven Ash Handling Execution'], ['Back-Pullout', 'Rapid Liner Maintenance']],
            'stages' => [
                ['01', 'Slurry Rheology Profiling', 'Particle size distribution, pH, and specific gravity (1.1–1.8 SG) analysis for settling-velocity sizing.'],
                ['02', 'Wear-Resistant Wet End', 'Thick-section high-chrome alloy or elastomer-lined casings with oversized expeller/gland seals.'],
                ['03', 'Gearbox & Fluid Coupling', 'Shock-absorbing fluid couplings and helical gearboxes preventing torque spikes on start-up.'],
                ['04', 'Cast Basalt Pipeline Support', 'Abrasion-proof cast basalt bends and wear-monitored discharge manifolds for extended uptime.']
            ],
            'specs' => [
                ['Wet-End Metallurgy', '27% High-Chrome Iron (A05/A49), Natural/Synthetic Rubber'],
                ['Specific Gravity', '1.05 to 1.80 SG abrasive slurries'],
                ['Seal Options', 'Expeller (dry gland), Packed Gland, Heavy-Duty Mechanical'],
                ['Companion Hardware', 'Fluid Couplings, Helical Gearboxes, Cast Basalt Bends'],
                ['Flagship Reference', 'NTPC Barh — Ash Handling Plant Pump + Gearbox-Fluid Coupling']
            ],
            'ref' => ['client' => 'National Thermal Power Corp. (NTPC), Barh', 'detail' => 'Complete Ash Handling Plant slurry pump skids integrated with gearbox, fluid coupling, and motor (SAM Turbo).'],
            'oems' => ['SAM Turbo' => '/sam-turbo-industry-pvt-ltd/', 'Premium Transmission' => '/premium/']
        ],
        1908 => [
            'group' => 'pumping', 'accent' => '#31607D', 'accent_dark' => '#1E262D',
            'kicker' => 'Pumping Applications • Mining & Quarries',
            'title' => 'High-Head Mine De-Watering Systems',
            'subtitle' => 'Engineered to keep open-cast and underground mines dry during peak monsoon surges—featuring pontoon-mounted HT submersibles and corrosion-resistant multistage units.',
            'badges' => ['Up to 650 HP HT', 'Acidic Pit Water Ready', 'Pontoon & Skid Mounted', 'Aqua Machineries'],
            'kpis' => [['650 HP', 'Tata Steel West Bokaro Unit'], ['3.3 / 6.6 kV', 'HT Submersible Capability'], ['Duplex SS', 'Acidic Mine Water Protection'], ['Zero Flood', 'Monsoon Emergency Readiness']],
            'stages' => [
                ['01', 'Pit Hydrology & Head Mapping', 'Calculating static lift, bench transitions, and peak monsoon inflow rates for fail-safe capacity.'],
                ['02', 'Pontoon / Floating Skid Build', 'Modular corrosion-protected pontoons with lifting davits and flexible discharge risers.'],
                ['03', 'HT Submersible Integration', 'High-voltage waterproof motors with thermal sensors, moisture probes, and soft-start panels.'],
                ['04', 'Automated Level Control', 'Ultrasonic/float level interlocks preventing dry-running and minimizing operator exposure in pits.']
            ],
            'specs' => [
                ['Power Range', '15 HP to 650+ HP (LT & HT 3.3kV / 6.6kV)'],
                ['Discharge Head', 'Up to 350 m vertical lift'],
                ['Corrosion Resistance', 'SS316, Duplex, Super Duplex for low-pH mine water'],
                ['Deployment Format', 'Floating Pontoon, Rail-Skid, or Stationary Sump'],
                ['Flagship Reference', 'Tata Steel, West Bokaro — 650 HP Pontoon HT Submersible']
            ],
            'ref' => ['client' => 'Tata Steel, West Bokaro', 'detail' => 'Breakthrough pontoon-mounted 650 HP HT Submersible mine de-watering system engineered with Aqua Machineries.'],
            'oems' => ['Aqua Machineries' => '/aqua-machineries-pvt-ltd/', 'Bharat Bijlee' => '/bharat-bijlee/']
        ],
        1910 => [
            'group' => 'pumping', 'accent' => '#31607D', 'accent_dark' => '#0c4a6e',
            'kicker' => 'Pumping Applications • Commercial & High-Rise',
            'title' => 'IE5 Smart Hydropneumatic Booster Systems',
            'subtitle' => 'Constant-pressure, VFD-controlled multi-pump booster skids for luxury hotels, high-rise townships, hospitals, and IT parks—eliminating overhead tank loads and pressure drops.',
            'badges' => ['IE5 Permanent Magnet', 'Constant Pressure VFD', 'BMS / Modbus Ready', 'Grundfos'],
            'kpis' => [['35–45%', 'Power Saved vs Fixed Speed'], ['±0.1 Bar', 'Pressure Stability Precision'], ['ITC Sonar', '5-Star Hospitality Reference'], ['Plug & Play', 'Pre-Tested SS316 Manifold Skids']],
            'stages' => [
                ['01', 'Peak Demand Diversity Modeling', 'Sizing multi-pump cascade sets (2 to 6 pumps) for both 3 AM trickle demand and 8 AM peak load.'],
                ['02', 'SS316 Multistage Skid Build', 'Factory-assembled vertical multistage stainless steel pumps on SS headers with diaphragm vessels.'],
                ['03', 'Intelligent Cascade Controller', 'Automatic pump alternation, soft-ramp pressure control, pipe-fill mode, and dry-run shutdown.'],
                ['04', 'BMS Integration & Telemetry', 'Real-time pressure, flow, and fault alarms routed straight into building management systems.']
            ],
            'specs' => [
                ['Motor Efficiency', 'IE5 Ultra-Premium Permanent Magnet (Grundfos MGE)'],
                ['Manifold & Wetted Parts', '100% AISI 304 / 316 Food-Grade Stainless Steel'],
                ['Pressure Control', 'Closed-loop PID via redundant 4–20mA pressure transducers'],
                ['Communications', 'BACnet, Modbus RTU/TCP, GENIbus'],
                ['Flagship References', 'ITC Sonar (Kolkata), Primarc Southwinds (Sonarpur)']
            ],
            'ref' => ['client' => 'ITC Sonar & Primarc Southwinds', 'detail' => 'IE5 high-efficiency hydro-pneumatic systems delivering silent, constant-pressure water across luxury hospitality and high-rise towers.'],
            'oems' => ['Grundfos' => '/grundfos/']
        ],
        1912 => [
            'group' => 'pumping', 'accent' => '#31607D', 'accent_dark' => '#0c4a6e',
            'kicker' => 'Pumping Applications • Commercial MEP',
            'title' => 'HVAC Chilled & Condenser Water Pumps',
            'subtitle' => 'Precision hydraulic circulation for primary/secondary chilled-water loops, cooling towers, and district cooling—engineered to prevent low Delta-T syndrome and cut chiller plant kW/TR.',
            'badges' => ['Variable Primary Flow', 'IE5 / VFD Integrated', 'Low-Noise End-Suction & Inline', 'Grundfos'],
            'kpis' => [['Up to 40%', 'HVAC Pumping kWh Reduction'], ['Infosys', 'IT Campus Execution'], ['RPSG K12', 'Integrated HVAC + Fire + PHE'], ['Zero Leak', 'Balanced SiC Mechanical Seals']],
            'stages' => [
                ['01', 'Chiller Loop & Delta-T Analysis', 'Matching pump head curves to chiller evaporator/condenser pressure drops and AHU control valves.'],
                ['02', 'Smart VFD Proportional Control', 'Automatically reducing pump speed quadratically at part-load—cutting power draw by the cube law.'],
                ['03', 'Vibration & Acoustic Isolation', 'Inertia bases, flexible bellows, and precision-balanced impellers for silent commercial plant rooms.'],
                ['04', 'Commissioning & Balancing', 'Flow-meter verification and BMS proportional-pressure tuning for peak seasonal efficiency.']
            ],
            'specs' => [
                ['Pump Types', 'Vertical Inline (TP/TPE), End-Suction (NB/NK), Split-Case'],
                ['Temperature Range', '-10°C to +120°C (Chilled, Condenser & Hot Water)'],
                ['Control Modes', 'Constant Differential Pressure, Proportional Pressure, Delta-T'],
                ['Energy Standard', 'IE3 / IE4 / IE5 integrated frequency converters'],
                ['Flagship References', 'Infosys Business Center (New Town), RPSG K12 School']
            ],
            'ref' => ['client' => 'Infosys Business Center, New Town', 'detail' => 'Customized HVAC chilled-water and PHE pumping systems engineered with Grundfos smart pumps.'],
            'oems' => ['Grundfos' => '/grundfos/']
        ],

        // ================= TREATMENT VERTICAL =================
        1897 => [
            'group' => 'treatment', 'is_hub' => true, 'accent' => '#356B65', 'accent_dark' => '#064e3b',
            'kicker' => 'Core Engineering Vertical • Water & Wastewater',
            'title' => 'Customized Water & Wastewater Treatment Plants',
            'subtitle' => 'Closing the water loop for townships, industries, and defence garrisons—from 10 m³/hr potable WTPs and high-recovery RO plants to 1,200 KLD STPs and solar-powered systems.',
            'badges' => ['WTP • RO • ETP • STP', 'Zero Liquid Discharge', 'Solar-Powered Options', 'Ion Exchange'],
            'kpis' => [['1,200 KLD', 'MES Panagarh STP Reference'], ['40 m³/hr', 'Hiland Greens WTP Executed'], ['Up to 85%', 'Greywater & Effluent Recovery'], ['CPCB / NGT', '100% Discharge Compliance']],
            'stages' => [
                ['01', 'Water Lab Characterization', 'Full chemical & biological assay (TDS, Iron, Hardness, COD, BOD, TSS) before process design.'],
                ['02', 'Process & Membrane Engineering', 'Tailored coagulation, PSF/ACF, Ultrafiltration, RO, MBBR/SBR/MBR trains built for lowest lifecycle cost.'],
                ['03', 'PLC Automated Skids', 'Auto-backwash valves, online TDS/pH/ORP sensors, and chemical dosing interlocks.'],
                ['04', 'Tertiary Reuse & O&M', 'Recycled water distribution for cooling towers, flushing, and landscaping backed by full O&M contracts.']
            ],
            'specs' => [
                ['WTP Capacity', '5 m³/hr to 250+ m³/hr (Potable & Process Water)'],
                ['STP / ETP Capacity', '10 KLD to 2,500+ KLD (MBBR, SBR, MBR, SAFF)'],
                ['RO & Ultrafiltration', 'Brackish & High-Recovery Industrial RO (up to 80%+)'],
                ['Authorized Partner', 'Ion Exchange (India) Ltd.'],
                ['Sustainability', 'IGBC / GRIHA Green Building & Solar PV Integration']
            ],
            'ref' => ['client' => 'MES Panagarh & Hiland Greens', 'detail' => '1,200 KLD STP for Defence (Panagarh) and 40 m³/hr WTP for Hiland Greens township (Ion Exchange).'],
            'oems' => ['Ion Exchange' => '/ion-exchange/', 'Smart Water & Solar' => '/renewable-energy-products/']
        ],
        1919 => [
            'group' => 'treatment', 'accent' => '#356B65', 'accent_dark' => '#064e3b',
            'kicker' => 'Treatment Applications • Potable & Process Water',
            'title' => 'Water Treatment Plants (WTP)',
            'subtitle' => 'Multi-stage clarification, iron removal, softening, and ultrafiltration plants engineered to convert borewell, river, or municipal raw water into crystal-clear IS 10500 potable water.',
            'badges' => ['IS 10500 Potable Spec', 'Iron & Hardness Removal', 'Auto-Backwash Valves', 'Ion Exchange'],
            'kpis' => [['40 m³/hr', 'Hiland Greens WTP'], ['10 m³/hr', 'Olympia Aqua Beaumont WTP'], ['< 0.1 ppm', 'Outlet Iron & Turbidity'], ['Compact', 'FRP & MSRL Skid Footprints']],
            'stages' => [
                ['01', 'Aeration & Chemical Dosing', 'Oxidation of dissolved iron/manganese and inline coagulant dosing for rapid floc formation.'],
                ['02', 'Multi-Grade Sand Filtration (MGF)', 'Deep-bed quartz media removing suspended solids and turbidity down to < 5 NTU.'],
                ['03', 'Activated Carbon & Iron Removal', 'Catalytic media & coconut-shell activated carbon eliminating odor, color, chlorine, and organics.'],
                ['04', 'Softening & UV/Chlorine Disinfection', 'Ion-exchange resin softening to prevent scale buildup followed by safe microbiological disinfection.']
            ],
            'specs' => [
                ['Standard Capacities', '5 m³/hr, 10 m³/hr, 20 m³/hr, 40 m³/hr up to 200 m³/hr'],
                ['Vessel Construction', 'FRP Composite, MSRL (Rubber Lined), MSEP, SS316'],
                ['Automation Level', 'Manual, Semi-Auto Multiport, or Full PLC Pneumatic'],
                ['Outlet Water Quality', 'Turbidity < 1 NTU, Iron < 0.1 mg/L, Hardness < 50 ppm'],
                ['Flagship References', 'Hiland Greens (40 m³/hr), Olympia Aqua Beaumont (10 m³/hr)']
            ],
            'ref' => ['client' => 'Hiland Greens & Olympia Real Estate', 'detail' => '40 m³/hr and 10 m³/hr customized WTPs commissioned in Maheshtala and Tangra using Ion Exchange technology.'],
            'oems' => ['Ion Exchange' => '/ion-exchange/', 'Grundfos' => '/grundfos/']
        ],
        1921 => [
            'group' => 'treatment', 'accent' => '#0d9488', 'accent_dark' => '#064e3b',
            'kicker' => 'Treatment Applications • Membrane Desalination',
            'title' => 'Industrial & Commercial Reverse Osmosis (RO)',
            'subtitle' => 'High-recovery brackish and process-grade RO systems with energy-recovery hydraulics, antiscalant automation, and seasonal TDS control for boiler feed, pharma, F&B, and drinking water.',
            'badges' => ['Up to 80% Recovery', 'Low-Fouling Membranes', 'Seasonal TDS Control', 'Ion Exchange • Grundfos'],
            'kpis' => [['98.5%', 'Salt Rejection Rate'], ['250 – 50,000', 'LPH Modular Skid Range'], ['Ambassa', 'India\'s 1st Solar TDS RO'], ['CIP Ready', 'Integrated Clean-in-Place']],
            'stages' => [
                ['01', 'Pre-Treatment & Micron Guard', 'UF / Dual-media filtration, antiscalant dosing, and 5-micron cartridge guards protecting membrane life.'],
                ['02', 'High-Pressure SS316 Pumping', 'Energy-efficient Grundfos CRN multistage high-pressure feed pumps with VFD soft-ramp.'],
                ['03', 'TFC Membrane Array', 'Low-energy thin-film composite spiral-wound membranes in FRP pressure vessels.'],
                ['04', 'Permeate Polishing & Remineralization', 'Online conductivity/TDS monitoring, pH correction, and optional UV sterilization.']
            ],
            'specs' => [
                ['Capacity Range', '250 LPH to 50,000+ LPH (Single & Two-Pass RO)'],
                ['Feed TDS Tolerance', '500 ppm to 10,000+ ppm brackish water'],
                ['High-Pressure Pumps', 'Grundfos CRN SS316 Vertical Multistage'],
                ['Controls', 'PLC with auto-flush, low-pressure trip & online TDS'],
                ['Innovation Reference', 'Ambassa, Tripura — India\'s 1st Seasonal TDS-Controlled Solar System']
            ],
            'ref' => ['client' => 'Ambassa Community Solar Water System, Tripura', 'detail' => 'India\'s first seasonal TDS-controlled solar-powered potable water treatment plant ensuring balanced mineralization year-round.'],
            'oems' => ['Ion Exchange' => '/ion-exchange/', 'Grundfos' => '/grundfos/', 'Smart Water' => '/renewable-energy-products/']
        ],
        1923 => [
            'group' => 'treatment', 'accent' => '#356B65', 'accent_dark' => '#064e3b',
            'kicker' => 'Treatment Applications • Circular Water',
            'title' => 'Sewage (STP) & Effluent Treatment Plants (ETP)',
            'subtitle' => 'Odor-free biological and physico-chemical treatment plants engineered to meet strict CPCB/NGT norms and turn 100% of wastewater into reusable water for HVAC, flushing, and green belts.',
            'badges' => ['MBBR • SBR • MBR', '1,200+ KLD Executed', 'Zero Odor Design', 'CPCB / NGT Compliant'],
            'kpis' => [['1,200 KLD', 'MES Panagarh STP'], ['< 10 mg/L', 'Outlet BOD₅ Achievable'], ['100%', 'Non-Potable Reuse Ready'], ['Low Sludge', 'High-Efficiency Diffused Aeration']],
            'stages' => [
                ['01', 'Screening & Oil-Grease Removal', 'Mechanical bar screens, grit chambers, and equalization tanks with coarse bubble mixing.'],
                ['02', 'Biological Reactor (MBBR/SBR/MBR)', 'High-surface-area media or membrane bioreactors rapidly digesting organic BOD/COD loads.'],
                ['03', 'Clarification & Sludge Dewatering', 'Tube-settler clarifiers and filter-press/centrifuge dewatering reducing sludge volume by 80%.'],
                ['04', 'Tertiary Polishing & Reuse', 'PSF, ACF, UF, and ozonation/chlorination delivering crystal-clear water for cooling & landscaping.']
            ],
            'specs' => [
                ['Technologies', 'MBBR, SBR, MBR, Activated Sludge, Physico-Chemical ETP'],
                ['Capacity Range', '10 KLD (Packaged FRP) to 2,500+ KLD (Custom-Engineered)'],
                ['Outlet Norms', 'BOD < 10 mg/L, COD < 50 mg/L, TSS < 10 mg/L (NGT Ready)'],
                ['Reuse Applications', 'Cooling Tower Makeup, Toilet Flushing, Landscaping, Dust Suppression'],
                ['Flagship Reference', 'MES Panagarh — 1,200 KLD Sewage Treatment Plant (Ion Exchange)']
            ],
            'ref' => ['client' => 'Military Engineer Services (MES), Panagarh', 'detail' => '1,200 KLD customized Sewage Treatment Plant executed with Ion Exchange for garrison-wide sustainable water recycling.'],
            'oems' => ['Ion Exchange' => '/ion-exchange/', 'Grundfos' => '/grundfos/']
        ],

        // ================= POWER TRANSMISSION VERTICAL =================
        1899 => [
            'group' => 'power', 'is_hub' => true, 'accent' => '#b45309', 'accent_dark' => '#1E262D',
            'kicker' => 'Core Engineering Vertical • Drives & Efficiency',
            'title' => 'Power Transmission, Motors & Automation',
            'subtitle' => 'Complete electro-mechanical drive trains—from 11kV HT motors and heavy-duty planetary gearboxes to PLC/SCADA automation and ultrasonic pumping energy audits.',
            'badges' => ['HT & LT Motors', 'Gearboxes & Fluid Couplings', 'PLC / VFD Automation', 'Bharat Bijlee • Marathon • Premium'],
            'kpis' => [['Up to 11 kV', 'HT Motor Supply Range'], ['IE2 → IE5', 'High-Efficiency Upgrades'], ['12–18 Mo', 'Typical Energy Audit Payback'], ['3 Tier-1', 'Power Transmission OEMs']],
            'stages' => [
                ['01', 'Load & Torque Profiling', 'Analyzing starting inertia, duty cycles (S1–S4), and ambient derating for exact drive selection.'],
                ['02', 'Motor & Gearbox Matching', 'Pairing Bharat Bijlee / Marathon motors with Premium Transmission gearboxes & fluid couplings.'],
                ['03', 'VFD & Control Panels', 'Harmonic-mitigated VFD/soft-starter panels with PLC/SCADA remote telemetry.'],
                ['04', 'Energy Audit & Retrofit', 'On-site power & flow diagnostics unlocking immediate utility bill reductions.']
            ],
            'specs' => [
                ['Motor Portfolio', 'LT (0.37–1,000 kW) & HT (160–5,000+ kW, 3.3/6.6/11 kV)'],
                ['Transmission Portfolio', 'Helical, Bevel-Helical, Planetary, Worm Gearboxes & Fluid Couplings'],
                ['Automation', 'VFD Drives, Soft Starters, PLC/HMI/SCADA Control Panels'],
                ['Authorized OEMs', 'Bharat Bijlee, Marathon Electric, Premium Transmission'],
                ['Services', 'Ultrasonic Energy Audits, Retrofit & Replacement, AMC']
            ],
            'ref' => ['client' => 'NTPC Barh, Tata Steel & Dalmia Cement', 'detail' => 'Heavy-duty motor, gearbox, fluid coupling, and HT pumping drive-train integrations across power, steel, and cement plants.'],
            'oems' => ['Bharat Bijlee' => '/bharat-bijlee/', 'Marathon Electric' => '/marathon-motors/', 'Premium Transmission' => '/premium/']
        ],
        1931 => [
            'group' => 'power', 'accent' => '#b45309', 'accent_dark' => '#1E262D',
            'kicker' => 'Power Transmission • High Voltage Drives',
            'title' => 'High Tension (HT) Electric Motors',
            'subtitle' => '3.3 kV, 6.6 kV, and 11 kV squirrel-cage and slip-ring HT motors engineered for cement mills, steel plants, power-station auxiliaries, and high-head mine de-watering.',
            'badges' => ['3.3 kV • 6.6 kV • 11 kV', 'CACA / CACW / TEFC', 'VPI Insulation Class F/H', 'Bharat Bijlee • Marathon'],
            'kpis' => [['160–5,000', 'kW Power Rating Range'], ['11 kV', 'Max Voltage Class'], ['IP55+', 'Harsh Dust/Moisture Rating'], ['VPI', 'Vacuum Pressure Impregnated']],
            'stages' => [
                ['01', 'Electrical & Mechanical Spec', 'Matching starting current limits, GD² load inertia, and voltage dips on plant HT buses.'],
                ['02', 'Cooling & Enclosure Selection', 'CACA (Air-to-Air), CACW (Air-to-Water), or rib-cooled TEFC frames for dusty industrial zones.'],
                ['03', 'Protection & Instrumentation', 'Stator RTDs, bearing temperature sensors, space heaters, and surge arrestors.'],
                ['04', 'Site Alignment & Commissioning', 'IR/PI testing, no-load vibration checks, and precision coupling to pumps, fans, or mills.']
            ],
            'specs' => [
                ['Voltage Ratings', '3.3 kV, 6.6 kV, 11 kV (50 Hz / 60 Hz)'],
                ['Rotor Types', 'Squirrel Cage & Wound Rotor (Slip Ring)'],
                ['Insulation System', 'Class F with Class B temperature rise (VPI Resin)'],
                ['Cooling Methods', 'IC411 (TEFC), IC611 (CACA), IC81W (CACW)'],
                ['Authorized OEMs', 'Marathon Electric, Bharat Bijlee']
            ],
            'ref' => ['client' => 'Power, Steel & Mining Sector Installations', 'detail' => 'Supply, integration, and commissioning of HT motors for high-head intake pumps, ID/FD fans, and ash slurry drives.'],
            'oems' => ['Marathon Electric' => '/marathon-motors/', 'Bharat Bijlee' => '/bharat-bijlee/']
        ],
        1933 => [
            'group' => 'power', 'accent' => '#b45309', 'accent_dark' => '#1E262D',
            'kicker' => 'Power Transmission • Low Voltage Drives',
            'title' => 'Low Tension (LT) & IE3/IE4 Efficiency Motors',
            'subtitle' => 'High-efficiency safe-area, flameproof (Ex d), and inverter-duty LT motors engineered to slash industrial electricity costs with drop-in IEC frame compatibility.',
            'badges' => ['IE2 • IE3 • IE4', 'Flameproof Ex d (Gas Gr. IIA/IIB/IIC)', 'Inverter / VFD Duty', 'Bharat Bijlee • Marathon'],
            'kpis' => [['0.37–1,000', 'kW Power Range'], ['IE3 / IE4', 'Premium Efficiency Classes'], ['Ex d / Ex n', 'Hazardous Area Certified'], ['Drop-In', 'Standard IEC Frame Retrofit']],
            'stages' => [
                ['01', 'Fleet Efficiency Audit', 'Identifying high-runtime legacy IE1/rewound motors draining excess power 24×7.'],
                ['02', 'Application-Matched Selection', 'Choosing TEFC, flameproof (petrochemical/mining), crane-duty, or smoke-extraction motors.'],
                ['03', 'VFD Compatibility Check', 'Insulated bearings and reinforced winding insulation for variable-speed operation.'],
                ['04', 'Rapid Drop-In Replacement', 'Zero-civil-work frame-matched swaps delivering immediate kWh savings from Day 1.']
            ],
            'specs' => [
                ['Efficiency Standards', 'IS 12615 / IEC 60034-30-1 (IE2, IE3, IE4)'],
                ['Frame Sizes', 'IEC 63 to 450 (Cast Iron & Aluminum)'],
                ['Hazardous Variants', 'Flameproof (Ex d), Increased Safety (Ex e), Non-Sparking'],
                ['Mounting Types', 'B3 (Foot), B5 (Flange), B35 (Foot+Flange), V1'],
                ['Authorized OEMs', 'Bharat Bijlee, Marathon Electric']
            ],
            'ref' => ['client' => 'Eastern & North-East Industrial Facilities', 'detail' => 'Fleet-wide IE3/IE4 motor upgrades and hazardous-area motor supplies for refineries, cement, and manufacturing plants.'],
            'oems' => ['Bharat Bijlee' => '/bharat-bijlee/', 'Marathon Electric' => '/marathon-motors/']
        ],
        1935 => [
            'group' => 'power', 'accent' => '#31607D', 'accent_dark' => '#1E262D',
            'kicker' => 'Power Transmission • Smart Controls',
            'title' => 'Pumping & Water Plant Automation (PLC / SCADA / VFD)',
            'subtitle' => 'Transform manual pump rooms and water plants into autonomous, remotely monitored smart assets—reducing operator error, energy waste, and unplanned breakdowns.',
            'badges' => ['PLC / HMI / SCADA', 'VFD & Soft Starters', 'IoT Cloud Telemetry', 'BMS Integration'],
            'kpis' => [['24×7', 'Autonomous Closed-Loop Control'], ['Real-Time', 'Flow, Pressure & TDS Alerts'], ['Up to 35%', 'VFD Part-Load Power Savings'], ['Zero', 'Dry-Run & Water-Hammer Trips']],
            'stages' => [
                ['01', 'Control Philosophy & P&ID', 'Mapping interlocks, pressure/level setpoints, and fail-safe sequences for pumps & treatment skids.'],
                ['02', 'Panel Engineering & Build', 'CPRI-tested MCC, VFD, and PLC panels with surge protection and harmonic filtering.'],
                ['03', 'SCADA / BMS Visualization', 'Intuitive HMI touchscreens and Modbus/BACnet gateways for centralized facility monitoring.'],
                ['04', 'Remote Diagnostics & Alerts', 'Automated SMS/cloud fault logging, runtime equalization, and predictive maintenance schedules.']
            ],
            'specs' => [
                ['Control Hardware', 'Industrial PLCs, Color HMIs, Smart VFDs & Soft Starters'],
                ['Field Instrumentation', 'Electromagnetic Flowmeters, Ultrasonic Level, Pressure, Online TDS/pH'],
                ['Protocols', 'Modbus RTU/TCP, Profibus, Ethernet/IP, BACnet, 4G IoT'],
                ['Panel Protection', 'IP54 / IP55 Powder-Coated Modular Enclosures'],
                ['Applications', 'Hydro-Pneumatic Stations, WTP/RO/STP Skids, Mine De-Watering']
            ],
            'ref' => ['client' => 'Automated Water & Commercial Pumping Installations', 'detail' => 'Customized VFD + PLC control panels engineered and deployed across townships, hospitality properties, and solar water stations.'],
            'oems' => ['Grundfos' => '/grundfos/', 'Bharat Bijlee' => '/bharat-bijlee/']
        ],
        1937 => [
            'group' => 'power', 'accent' => '#3B705E', 'accent_dark' => '#064e3b',
            'kicker' => 'Advisory & Retention • Guaranteed ROI',
            'title' => 'Pumping & Plant Energy Audits',
            'subtitle' => 'Pumping systems consume up to 25% of industrial & commercial electricity—and most run 20%–40% below peak efficiency. Our non-intrusive ultrasonic audits pinpoint exact kWh waste and payback.',
            'badges' => ['Non-Intrusive Ultrasonic', 'Clamp-On Power Logging', '12–18 Month ROI', 'End-to-End Retrofit Execution'],
            'kpis' => [['20–40%', 'Typical Pumping Power Saved'], ['Zero', 'Shutdown Needed for Audit'], ['12–18 Mo', 'Average Retrofit Payback'], ['CO₂', 'Quantified ESG Carbon Report']],
            'stages' => [
                ['01', 'Non-Intrusive Field Logging', 'Clamp-on ultrasonic flowmeters, pressure gauges, and 3-phase power analyzers measure live wire-to-water efficiency.'],
                ['02', 'System Curve Diagnostics', 'Identifying throttled valves, oversized impellers, degraded wear rings, and fixed-speed part-load waste.'],
                ['03', 'Bankable ROI Report', 'Detailed audit report comparing current baseline kWh against IE5/VFD retrofit cost and payback months.'],
                ['04', 'Retrofit Execution & Verification', 'We supply, install, commission, and re-measure post-retrofit savings to verify promised ROI.']
            ],
            'specs' => [
                ['Audit Instruments', 'Ultrasonic Transit-Time Flowmeter, 3-Phase Power Analyzer, Vibration Meter'],
                ['Target Systems', 'HVAC Chilled Water, Hydro-Pneumatic Boosters, Process & Intake Pumps'],
                ['Deliverable', 'Executive Audit Report + Pump-by-Pump Payback & CO₂ Reduction Sheet'],
                ['Downtime Required', 'Zero (Non-invasive clamp-on measurements)'],
                ['Ideal For', 'Hotels, IT Parks, Hospitals, Steel/Power/Cement Plants, Townships']
            ],
            'ref' => ['client' => 'Hospitality, IT & Industrial Facilities Across Eastern India', 'detail' => 'Field energy audits leading to IE5 Grundfos & VFD retrofits delivering 25%–38% verified electrical savings.'],
            'oems' => ['Grundfos' => '/grundfos/', 'Bharat Bijlee' => '/bharat-bijlee/']
        ],
        1765 => [
            'group' => 'power', 'accent' => '#b45309', 'accent_dark' => '#1E262D',
            'kicker' => 'Power Transmission • Mechanical Drives',
            'title' => 'Industrial Gearboxes & Fluid Couplings',
            'subtitle' => 'High-torque Helical, Bevel-Helical, Planetary, and Worm gearboxes paired with shock-absorbing Fluid Couplings—engineered for conveyors, crushers, cooling towers, and ash slurry drives.',
            'badges' => ['Helical & Bevel-Helical', 'Planetary & Worm', 'Constant/Variable Fluid Couplings', 'Premium Transmission'],
            'kpis' => [['Up to 98%', 'Helical Stage Efficiency'], ['Soft Start', 'Overload & Shock Protection'], ['NTPC Barh', 'Proven Coupling Execution'], ['Custom', 'Drop-In Industrial Replacements']],
            'stages' => [
                ['01', 'Service Factor & Torque Sizing', 'AGMA/DIN service-factor selection for heavy shock loads in mining, cement, and power plants.'],
                ['02', 'Fluid Coupling Integration', 'Hydrodynamic torque limiting that protects motors and gear teeth during jammed-load start-ups.'],
                ['03', 'Thermal & Lubrication Design', 'Optimized oil sumps, cooling fans, or external lube skids for high-ambient Indian plants.'],
                ['04', 'Precision Alignment & Spares', 'Complete baseplate assembly, coupling alignment, and genuine OEM spare support.']
            ],
            'specs' => [
                ['Gearbox Types', 'Helical, Bevel-Helical, Planetary, Worm, Geared Motors'],
                ['Fluid Couplings', 'Constant-Fill & Scoop-Controlled Variable-Speed Couplings'],
                ['Industries Served', 'Power (Ash/Coal Handling), Steel, Mining, Cement, Paper'],
                ['Authorized OEM', 'Premium Transmission Ltd.'],
                ['Flagship Reference', 'NTPC Barh — Slurry Pump + Gearbox-Fluid Coupling Assembly']
            ],
            'ref' => ['client' => 'NTPC Barh & Heavy Industrial Plants', 'detail' => 'Heavy-duty gearbox and fluid coupling assemblies engineered for continuous ash-handling and bulk material drives.'],
            'oems' => ['Premium Transmission' => '/premium/', 'SAM Turbo' => '/sam-turbo-industry-pvt-ltd/']
        ]
    ];
}

// 1. Header Visibility & Design System CSS for All 16 Application Pages
add_action('wp_head', function () {
    $pages = ts_get_application_pages();
    $ids = array_keys($pages);
    if (!is_page($ids)) return;
    $cur = $pages[get_queried_object_id()];
    $acc = $cur['accent'];
    $accd = $cur['accent_dark'];
    ?>
    <style>
        /* Fix Astra transparent header overlap & white-on-light-blue tagline across all Application pages */
        .site-header, .ast-primary-header-bar {
            background: rgba(255,255,255,0.98) !important;
            box-shadow: 0 2px 16px rgba(30, 38, 45,0.07) !important;
            position: relative !important;
            z-index: 60 !important;
        }
        .site-header *, .ast-primary-header-bar * { color: #1E262D !important; }
        .ts-nav-highlight > a { color: #356B65 !important; }
        /* Hide redundant plain Astra title box & expand container cleanly */
        .entry-header, .ast-single-post-title { display: none !important; }
        .ast-separate-container .ast-article-single,
        .ast-separate-container #primary { background: transparent !important; padding: 0 !important; margin: 0 auto !important; box-shadow: none !important; }

        /* Application Suite Variables */
        .tsa-wrap { --tsa-acc: <?php echo esc_attr($acc); ?>; --tsa-dark: <?php echo esc_attr($accd); ?>; max-width: 1220px; margin: 26px auto 64px; padding: 0 20px; font-family: inherit; color: #2A333B; box-sizing: border-box; }
        .tsa-wrap * { box-sizing: border-box; }

        /* Sibling Quick-Switch Navigation Bar */
        .tsa-subnav { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; background: #fff; border: 1px solid #E5DFD5; border-radius: 14px; padding: 10px 14px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(30, 38, 45,0.04); }
        .tsa-subnav-lbl { font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: #69665F; margin-right: 6px; padding: 0 6px; }
        .tsa-pill { font-size: 13px; font-weight: 600; color: #3A3F44 !important; text-decoration: none !important; padding: 7px 14px; border-radius: 999px; background: #FAF8F4; border: 1px solid #E5DFD5; transition: all .2s; }
        .tsa-pill:hover, .tsa-pill.active { background: var(--tsa-acc); color: #fff !important; border-color: var(--tsa-acc); }

        /* Architectural Blueprint Hero */
        .tsa-hero {
            position: relative; overflow: hidden; border-radius: 22px; padding: 58px 44px; margin-bottom: 44px; color: #fff;
            background: linear-gradient(128deg, #1E262D 0%, var(--tsa-dark) 58%, var(--tsa-acc) 135%);
            box-shadow: 0 24px 60px rgba(30, 38, 45,0.18);
        }
        .tsa-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.14; pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.22) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .tsa-hero-inner { position: relative; z-index: 2; max-width: 880px; }
        .tsa-kicker { text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px; font-weight: 800; color: #C9A472; margin-bottom: 12px; }
        .tsa-hero h1 { font-size: clamp(30px, 4.2vw, 48px); font-weight: 800; line-height: 1.12; margin: 0 0 16px; color: #fff; letter-spacing: -0.025em; }
        .tsa-hero p { font-size: 16.5px; line-height: 1.7; color: #E5DFD5; margin: 0 0 26px; max-width: 740px; }
        .tsa-badges { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 28px; }
        .tsa-hbadge { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px); color: #FAF8F4; font-size: 12.5px; font-weight: 600; padding: 6px 13px; border-radius: 999px; }

        /* KPI Strip */
        .tsa-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 52px; }
        .tsa-kpi { background: #fff; border: 1px solid #E5DFD5; border-top: 4px solid var(--tsa-acc); border-radius: 14px; padding: 22px; box-shadow: 0 6px 18px rgba(30, 38, 45,0.04); }
        .tsa-kpi-val { font-size: 28px; font-weight: 800; color: #1E262D; line-height: 1.15; margin-bottom: 6px; }
        .tsa-kpi-lbl { font-size: 13px; color: #69665F; font-weight: 600; }

        /* Section Titles */
        .tsa-sec { margin-bottom: 56px; }
        .tsa-sec-kicker { text-transform: uppercase; letter-spacing: 0.14em; font-size: 12px; font-weight: 800; color: var(--tsa-acc); margin-bottom: 6px; }
        .tsa-h2 { font-size: 30px; font-weight: 800; color: #1E262D; margin: 0 0 12px; letter-spacing: -0.02em; }
        .tsa-lead { font-size: 15.5px; color: #515355; line-height: 1.7; max-width: 780px; margin: 0 0 26px; }

        /* Interactive Process Schematic */
        .tsa-flow-steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 18px; }
        .tsa-step { text-align: left; background: #fff; border: 1.5px solid #E5DFD5; border-radius: 14px; padding: 20px; cursor: pointer; transition: all .22s ease; position: relative; }
        .tsa-step:hover, .tsa-step.active { border-color: var(--tsa-acc); background: #FAF8F4; transform: translateY(-3px); box-shadow: 0 10px 24px rgba(30, 38, 45,0.07); }
        .tsa-step.active { background: linear-gradient(135deg, #1E262D 0%, var(--tsa-dark) 100%); color: #fff; }
        .tsa-step-num { font-size: 12px; font-weight: 800; color: var(--tsa-acc); margin-bottom: 6px; letter-spacing: 0.1em; }
        .tsa-step.active .tsa-step-num { color: #C9A472; }
        .tsa-step-ttl { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
        .tsa-step-desc { font-size: 13.5px; line-height: 1.55; opacity: 0.85; }

        /* Interactive Engineering Calculator Card */
        .tsa-calc { background: linear-gradient(135deg, #1E262D 0%, #17253b 100%); color: #fff; border-radius: 18px; padding: 36px 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 32px; align-items: center; }
        .tsa-sl-row { margin-bottom: 18px; }
        .tsa-sl-hdr { display: flex; justify-content: space-between; font-size: 14px; font-weight: 600; color: #E5DFD5; margin-bottom: 8px; }
        .tsa-sl-hdr span { color: #7EA4BC; font-weight: 800; }
        .tsa-range { width: 100%; accent-color: var(--tsa-acc); cursor: pointer; }
        .tsa-calc-res { background: rgba(255,255,255,0.06); border: 1px solid rgba(125,211,252,0.28); border-radius: 14px; padding: 26px; }
        .tsa-res-big { font-size: 34px; font-weight: 800; color: #4ade80; line-height: 1.15; margin: 6px 0 8px; }
        .tsa-res-sub { font-size: 14px; color: #D2C9BC; line-height: 1.6; margin-bottom: 18px; }

        /* Spec Matrix + Reference Split */
        .tsa-split { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 24px; }
        .tsa-panel { background: #fff; border: 1px solid #E5DFD5; border-radius: 16px; padding: 28px; box-shadow: 0 4px 16px rgba(30, 38, 45,0.04); }
        .tsa-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tsa-table td { padding: 12px 10px; border-bottom: 1px solid #F3EFE8; vertical-align: top; }
        .tsa-table td:first-child { font-weight: 700; color: #1E262D; width: 38%; }
        .tsa-table td:last-child { color: #515355; }
        .tsa-ref-box { background: linear-gradient(135deg, #FAF8F4 0%, #F9F6F0 100%); border: 1px solid #DDD4C6; border-left: 5px solid var(--tsa-acc); border-radius: 14px; padding: 24px; margin-bottom: 20px; }

        /* Hub Child Directory Cards */
        .tsa-hub-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .tsa-hub-card { background: #fff; border: 1px solid #E5DFD5; border-radius: 14px; padding: 24px; text-decoration: none !important; color: inherit !important; transition: all .22s ease; display: flex; flex-direction: column; }
        .tsa-hub-card:hover { transform: translateY(-5px); border-color: var(--tsa-acc); box-shadow: 0 14px 28px rgba(30, 38, 45,0.08); }
        .tsa-hub-card h3 { font-size: 18px; font-weight: 700; color: #1E262D; margin: 0 0 8px; }
        .tsa-hub-card p { font-size: 14px; color: #515355; line-height: 1.6; margin: 0 0 16px; }
        .tsa-hub-link { margin-top: auto; font-size: 13.5px; font-weight: 700; color: var(--tsa-acc); }
    
        /* SITE-WIDE VISIBILITY FIX: Override Astra global white button text on inactive Stage cards */
        button.tsa-step, .tsa-step{color:#1E262D!important}
        button.tsa-step .tsa-step-ttl, .tsa-step .tsa-step-ttl{color:#1E262D!important;opacity:1!important}
        button.tsa-step .tsa-step-desc, .tsa-step .tsa-step-desc{color:#515355!important;opacity:1!important}
        button.tsa-step.active, .tsa-step.active, button.tsa-step.is-active, .tsa-step.is-active{color:#ffffff!important}
        button.tsa-step.active .tsa-step-ttl, .tsa-step.active .tsa-step-ttl, button.tsa-step.is-active .tsa-step-ttl{color:#ffffff!important}
        button.tsa-step.active .tsa-step-desc, .tsa-step.active .tsa-step-desc, button.tsa-step.is-active .tsa-step-desc{color:#E5DFD5!important}
        .tsa-step-num{opacity:1!important}
    </style>
    <?php
}, 30);

// 2. Render Bespoke Application Experience on All 16 Pages
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    $pages = ts_get_application_pages();
    $pid = get_queried_object_id();
    if (!isset($pages[$pid])) return $content;

    $p = $pages[$pid];
    $group = $p['group'];

    $nav_groups = [
        'pumping' => [
            'label' => 'Pumping Division',
            'items' => [
                1895 => ['Overview', '/pumping/'],
                1904 => ['Intake', '/intake/'],
                1906 => ['Slurry', '/slurry/'],
                1908 => ['Mine De-Watering', '/mine-de-watering/'],
                1910 => ['Hydropneumatic', '/hydropneumatic-systems/'],
                1912 => ['HVAC Pumps', '/hvac-pumps/'],
            ]
        ],
        'treatment' => [
            'label' => 'Treatment Division',
            'items' => [
                1897 => ['Overview', '/treatment/'],
                1919 => ['WTP', '/wtp/'],
                1921 => ['RO Systems', '/ro/'],
                1923 => ['ETP / STP', '/etp-stp/'],
                1925 => ['Smart Water & Solar', '/renewable-energy-products/'],
            ]
        ],
        'power' => [
            'label' => 'Power Transmission',
            'items' => [
                1899 => ['Overview', '/power-transmission/'],
                1931 => ['HT Motors', '/ht-motor/'],
                1933 => ['LT Motors', '/lt-motor/'],
                1935 => ['Automation', '/automation/'],
                1937 => ['Energy Audits', '/energy-audits/'],
                1765 => ['Gearboxes & Couplings', '/gear-box-worm-gear-box-helical-gear-box-planetary-gear-box-bevel-helical-gear-box-fluid-couplings/'],
            ]
        ]
    ];

    $nav = $nav_groups[$group];
    $base = 'https://www.technoservicesengineering.com';

    ob_start(); ?>
    <div class="tsa-wrap">
        <!-- SIBLING QUICK-NAVIGATION BAR -->
        <nav class="tsa-subnav" aria-label="<?php echo esc_attr($nav['label']); ?>">
            <span class="tsa-subnav-lbl"><?php echo esc_html($nav['label']); ?>:</span>
            <?php foreach ($nav['items'] as $id => $item): ?>
                <a href="<?php echo esc_url($base . $item[1]); ?>" class="tsa-pill <?php echo ($id === $pid) ? 'active' : ''; ?>">
                    <?php echo esc_html($item[0]); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- ARCHITECTURAL BLUEPRINT HERO -->
        <section class="tsa-hero">
            <div class="tsa-hero-inner">
                <div class="tsa-kicker"><?php echo esc_html($p['kicker']); ?></div>
                <h1><?php echo esc_html($p['title']); ?></h1>
                <p><?php echo esc_html($p['subtitle']); ?></p>
                <div class="tsa-badges">
                    <?php foreach ($p['badges'] as $b): ?>
                        <span class="tsa-hbadge"><?php echo esc_html($b); ?></span>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <button type="button" class="ts-btn" style="background:var(--tsa-acc);" onclick="tsOpenModal('Technical RFQ: <?php echo esc_js($p['title']); ?>')">Request Engineering Proposal →</button>
                    <a href="#tsa-calculator" class="ts-btn ts-btn-outline">Launch Preliminary Estimator ↓</a>
                </div>
            </div>
        </section>

        <!-- ENGINEERING KPI STRIP -->
        <section class="tsa-kpis">
            <?php foreach ($p['kpis'] as $k): ?>
                <div class="tsa-kpi">
                    <div class="tsa-kpi-val"><?php echo esc_html($k[0]); ?></div>
                    <div class="tsa-kpi-lbl"><?php echo esc_html($k[1]); ?></div>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- HUB DIRECTORY (ONLY ON PARENT HUB PAGES) -->
        <?php if (!empty($p['is_hub'])): ?>
        <section class="tsa-sec">
            <div class="tsa-sec-kicker">Explore Specialized Sub-Applications</div>
            <h2 class="tsa-h2">Select Your Engineering Domain</h2>
            <div class="tsa-hub-grid">
                <?php foreach ($nav['items'] as $cid => $citem): if ($cid === $pid) continue;
                    $cdesc = isset($pages[$cid]) ? $pages[$cid]['subtitle'] : 'Solar-powered water systems, 5 R\'s sustainability, and Carbon Credit infrastructure.';
                ?>
                    <a class="tsa-hub-card" href="<?php echo esc_url($base . $citem[1]); ?>">
                        <h3><?php echo esc_html($citem[0]); ?></h3>
                        <p><?php echo esc_html(wp_trim_words($cdesc, 18)); ?></p>
                        <span class="tsa-hub-link">Open Engineering Suite →</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- INTERACTIVE 4-STAGE PROCESS SCHEMATIC -->
        <section class="tsa-sec">
            <div class="tsa-sec-kicker">Concept to Commissioning Architecture</div>
            <h2 class="tsa-h2">Interactive System Engineering Workflow</h2>
            <p class="tsa-lead">Click any stage below to inspect how Techno Services designs, integrates, and commissions <?php echo esc_html(strtolower($p['title'])); ?>.</p>
            <div class="tsa-flow-steps" data-tsa-flow>
                <?php foreach ($p['stages'] as $idx => $st): ?>
                    <button type="button" class="tsa-step <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="tsaSelectStep(this)">
                        <div class="tsa-step-num">STAGE <?php echo esc_html($st[0]); ?></div>
                        <div class="tsa-step-ttl"><?php echo esc_html($st[1]); ?></div>
                        <div class="tsa-step-desc"><?php echo esc_html($st[2]); ?></div>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- VERTICAL-SPECIFIC INTERACTIVE ENGINEERING CALCULATOR -->
        <section class="tsa-sec tsa-calc" id="tsa-calculator" data-tsa-calc="<?php echo esc_attr($group); ?>">
            <?php if ($group === 'pumping'): ?>
                <div>
                    <div class="tsa-sec-kicker" style="color:#7EA4BC;">Interactive Hydraulic Estimator</div>
                    <h2 class="tsa-h2" style="color:#fff;">Preliminary Duty-Point Estimator (Indicative Only)</h2>
                    <p style="color:#D2C9BC;font-size:14.5px;line-height:1.65;margin-bottom:22px;">Share your approximate flow rate, head, and fluid specific gravity for an indicative power reference. Every enquiry is addressed as a specific case—final equipment is always engineered by our technical team, never self-selected from generic curves.</p>
                    <div class="tsa-sl-row"><div class="tsa-sl-hdr"><label for="tsaP1">Flow Rate (m³/hr)</label><span id="tsaP1v">120 m³/hr</span></div><input type="range" id="tsaP1" class="tsa-range" min="10" max="1500" step="10" value="120" /></div>
                    <div class="tsa-sl-row"><div class="tsa-sl-hdr"><label for="tsaP2">Total Dynamic Head (m)</label><span id="tsaP2v">45 m</span></div><input type="range" id="tsaP2" class="tsa-range" min="10" max="250" step="5" value="45" /></div>
                    <div class="tsa-sl-row" style="margin-bottom:0;"><div class="tsa-sl-hdr"><label for="tsaP3">Fluid Specific Gravity (SG)</label><span id="tsaP3v">1.00 (Water)</span></div><input type="range" id="tsaP3" class="tsa-range" min="1.0" max="1.6" step="0.05" value="1.0" /></div>
                </div>
                <div class="tsa-calc-res">
                    <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.1em;color:#8B857C;font-weight:700;">Recommended Motor Rating (at ~75% Pump Eff.)</div>
                    <div class="tsa-res-big" id="tsaOutMain">30 HP</div>
                    <div class="tsa-res-sub" id="tsaOutSub">Shaft Power: 19.6 kW • Hydraulic Power: 14.7 kW</div>
                    <button type="button" class="ts-btn" style="width:100%;" onclick="tsOpenModal('Pump Sizing RFQ: ' + document.getElementById('tsaOutMain').textContent + ' (' + document.getElementById('tsaP1v').textContent + ' @ ' + document.getElementById('tsaP2v').textContent + ')')">Send Duty Point to Engineer →</button>
                </div>
            <?php elseif ($group === 'treatment'): ?>
                <div>
                    <div class="tsa-sec-kicker" style="color:#6ee7b7;">Preliminary Plant Requirement Estimator</div>
                    <h2 class="tsa-h2" style="color:#fff;">Plant Capacity &amp; Water Reuse Estimator</h2>
                    <p style="color:#D2C9BC;font-size:14.5px;line-height:1.65;margin-bottom:22px;">Estimate hourly treatment throughput, annual recycled water volume, and tanker/municipal water cost savings.</p>
                    <div class="tsa-sl-row"><div class="tsa-sl-hdr"><label for="tsaT1">Daily Plant Capacity (KLD)</label><span id="tsaT1v">200 KLD</span></div><input type="range" id="tsaT1" class="tsa-range" min="10" max="1500" step="10" value="200" /></div>
                    <div class="tsa-sl-row"><div class="tsa-sl-hdr"><label for="tsaT2">Target Water Recovery (%)</label><span id="tsaT2v">80%</span></div><input type="range" id="tsaT2" class="tsa-range" min="55" max="92" step="1" value="80" /></div>
                    <div class="tsa-sl-row" style="margin-bottom:0;"><div class="tsa-sl-hdr"><label for="tsaT3">Fresh Water Cost (₹ / KL)</label><span id="tsaT3v">₹45 / KL</span></div><input type="range" id="tsaT3" class="tsa-range" min="20" max="120" step="5" value="45" /></div>
                </div>
                <div class="tsa-calc-res">
                    <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.1em;color:#8B857C;font-weight:700;">Estimated Annual Fresh-Water Savings</div>
                    <div class="tsa-res-big" id="tsaOutMain">₹26,28,000 / yr</div>
                    <div class="tsa-res-sub" id="tsaOutSub">Design Throughput: 10.0 m³/hr (20 hr duty) • 58.4 Million Litres/yr Recycled</div>
                    <button type="button" class="ts-btn ts-btn-eco" style="width:100%;" onclick="tsOpenModal('Treatment Plant RFQ: ' + document.getElementById('tsaT1v').textContent + ' (' + '<?php echo esc_js($p['title']); ?>' + ')')">Request Process Proposal &amp; BOQ →</button>
                </div>
            <?php else: ?>
                <div>
                    <div class="tsa-sec-kicker" style="color:#CFA063;">Interactive Efficiency &amp; Payback Tool</div>
                    <h2 class="tsa-h2" style="color:#fff;">Pumping Energy Audit &amp; VFD Savings Estimator</h2>
                    <p style="color:#D2C9BC;font-size:14.5px;line-height:1.65;margin-bottom:22px;">Calculate annual energy savings from upgrading legacy drives to IE3/IE4/IE5 motors or adding VFD automation.</p>
                    <div class="tsa-sl-row"><div class="tsa-sl-hdr"><label for="tsaE1">Installed Motor Load (kW)</label><span id="tsaE1v">75 kW</span></div><input type="range" id="tsaE1" class="tsa-range" min="5" max="500" step="5" value="75" /></div>
                    <div class="tsa-sl-row"><div class="tsa-sl-hdr"><label for="tsaE2">Annual Operating Hours</label><span id="tsaE2v">5,500 hrs/yr</span></div><input type="range" id="tsaE2" class="tsa-range" min="1500" max="8400" step="100" value="5500" /></div>
                    <div class="tsa-sl-row" style="margin-bottom:0;"><div class="tsa-sl-hdr"><label for="tsaE3">Expected Efficiency / VFD Gain (%)</label><span id="tsaE3v">18%</span></div><input type="range" id="tsaE3" class="tsa-range" min="4" max="35" step="1" value="18" /></div>
                </div>
                <div class="tsa-calc-res">
                    <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.1em;color:#8B857C;font-weight:700;">Estimated Annual Electricity Savings (at ₹9/kWh)</div>
                    <div class="tsa-res-big" id="tsaOutMain">₹6,68,250 / yr</div>
                    <div class="tsa-res-sub" id="tsaOutSub">74,250 kWh/yr saved • 60.9 Tonnes CO₂ avoided annually</div>
                    <button type="button" class="ts-btn" style="width:100%;background:#b45309;" onclick="tsOpenModal('Drive & Audit RFQ: ' + document.getElementById('tsaE1v').textContent + ' (' + document.getElementById('tsaOutMain').textContent + ' est. savings)')">Schedule On-Site Power Audit →</button>
                </div>
            <?php endif; ?>
        </section>

        <!-- TECHNICAL SPECIFICATION MATRIX + PROVEN REFERENCE -->
        <section class="tsa-sec tsa-split">
            <div class="tsa-panel">
                <div class="tsa-sec-kicker">Technical Envelope</div>
                <h2 class="tsa-h2" style="font-size:24px;">Engineering Specifications</h2>
                <table class="tsa-table">
                    <?php foreach ($p['specs'] as $sp): ?>
                        <tr><td><?php echo esc_html($sp[0]); ?></td><td><?php echo esc_html($sp[1]); ?></td></tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="tsa-panel" style="display:flex;flex-direction:column;">
                <div class="tsa-sec-kicker">Field-Proven Execution</div>
                <h2 class="tsa-h2" style="font-size:24px;">Reference Installation &amp; OEMs</h2>
                <div class="tsa-ref-box">
                    <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;color:var(--tsa-acc);margin-bottom:6px;">Verified Client Reference</div>
                    <h3 style="margin:0 0 8px;font-size:19px;color:#1E262D;"><?php echo esc_html($p['ref']['client']); ?></h3>
                    <p style="margin:0;font-size:14.5px;color:#3A3F44;line-height:1.6;"><?php echo esc_html($p['ref']['detail']); ?></p>
                </div>
                <div style="margin-bottom:20px;">
                    <div style="font-size:12.5px;font-weight:700;color:#69665F;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:10px;">Authorized OEM Partners</div>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <?php foreach ($p['oems'] as $oname => $ourl): ?>
                            <a href="<?php echo esc_url($base . $ourl); ?>" class="tsa-pill"><?php echo esc_html($oname); ?> →</a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="margin-top:auto;display:flex;flex-wrap:wrap;gap:10px;">
                    <button type="button" class="ts-btn" style="background:var(--tsa-acc);" onclick="tsOpenModal('Specs & Quote: <?php echo esc_js($p['title']); ?>')">Get Datasheet &amp; Quote</button>
                    <a href="<?php echo esc_url($base . '/infrastructure/'); ?>" class="ts-btn ts-btn-ghost">View Infrastructure Projects</a>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}, 98);

// 3. Interactive JS for Process Flow + Calculators
add_action('wp_footer', function () {
    if (!is_page(array_keys(ts_get_application_pages()))) return;
    ?>
    <script>
    function tsaSelectStep(el){
        var wrap = el.closest('[data-tsa-flow]');
        if (!wrap) return;
        wrap.querySelectorAll('.tsa-step').forEach(function(s){ s.classList.remove('active'); });
        el.classList.add('active');
    }

    (function(){
        var calc = document.querySelector('[data-tsa-calc]');
        if (!calc) return;
        var mode = calc.dataset.tsaCalc;
        var outMain = document.getElementById('tsaOutMain');
        var outSub = document.getElementById('tsaOutSub');

        if (mode === 'pumping') {
            var q = document.getElementById('tsaP1'), h = document.getElementById('tsaP2'), sg = document.getElementById('tsaP3');
            function updP(){
                var Q = parseFloat(q.value), H = parseFloat(h.value), SG = parseFloat(sg.value);
                document.getElementById('tsaP1v').textContent = Q + ' m³/hr';
                document.getElementById('tsaP2v').textContent = H + ' m';
                document.getElementById('tsaP3v').textContent = SG.toFixed(2) + (SG > 1.05 ? ' (Slurry/Heavy)' : ' (Water)');
                var hydKw = (Q * H * SG) / 367;
                var shaftKw = hydKw / 0.75;
                var recHp = Math.ceil((shaftKw * 1.15) / 0.746 / 5) * 5;
                outMain.textContent = Math.max(5, recHp) + ' HP';
                outSub.textContent = 'Shaft Power: ' + shaftKw.toFixed(1) + ' kW • Hydraulic Power: ' + hydKw.toFixed(1) + ' kW (incl. 15% safety margin)';
            }
            [q, h, sg].forEach(function(el){ el.addEventListener('input', updP); });
            updP();
        } else if (mode === 'treatment') {
            var kld = document.getElementById('tsaT1'), rec = document.getElementById('tsaT2'), cost = document.getElementById('tsaT3');
            function updT(){
                var K = parseFloat(kld.value), R = parseFloat(rec.value), C = parseFloat(cost.value);
                document.getElementById('tsaT1v').textContent = K + ' KLD';
                document.getElementById('tsaT2v').textContent = R + '%';
                document.getElementById('tsaT3v').textContent = '₹' + C + ' / KL';
                var m3hr = (K / 20).toFixed(1);
                var klYr = K * (R / 100) * 365;
                var inrYr = Math.round(klYr * C);
                outMain.textContent = '₹' + inrYr.toLocaleString('en-IN') + ' / yr';
                outSub.textContent = 'Design Throughput: ' + m3hr + ' m³/hr (20 hr duty) • ' + (klYr / 1000).toFixed(1) + ' Million Litres/yr Recycled';
            }
            [kld, rec, cost].forEach(function(el){ el.addEventListener('input', updT); });
            updT();
        } else {
            var kw = document.getElementById('tsaE1'), hrs = document.getElementById('tsaE2'), gain = document.getElementById('tsaE3');
            function updE(){
                var KW = parseFloat(kw.value), HR = parseFloat(hrs.value), G = parseFloat(gain.value);
                document.getElementById('tsaE1v').textContent = KW + ' kW';
                document.getElementById('tsaE2v').textContent = HR.toLocaleString('en-IN') + ' hrs/yr';
                document.getElementById('tsaE3v').textContent = G + '%';
                var kwhYr = KW * HR * (G / 100);
                var inrYr = Math.round(kwhYr * 9);
                var co2 = (kwhYr * 0.00082).toFixed(1);
                outMain.textContent = '₹' + inrYr.toLocaleString('en-IN') + ' / yr';
                outSub.textContent = Math.round(kwhYr).toLocaleString('en-IN') + ' kWh/yr saved • ' + co2 + ' Tonnes CO₂ avoided annually';
            }
            [kw, hrs, gain].forEach(function(el){ el.addEventListener('input', updE); });
            updE();
        }
    })();
    </script>
    <?php
}, 35);
