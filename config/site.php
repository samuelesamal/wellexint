<?php

/*
|--------------------------------------------------------------------------
| Wellex Interiors site content
|--------------------------------------------------------------------------
| Company details, navigation and service pages. Edit text here rather
| than in the Blade views.
*/

return [

    'name' => 'Wellex Interiors',
    'legal_name' => 'Wellex Interiors Ltd',
    'tagline' => 'We are an interior design studio based in Uganda, passionate about creating sophisticated, sustainable, bespoke interiors for homes, offices and showrooms.',

    'contact' => [
        'address' => ['2nd Floor, Anik Building', 'Plot 91–97, Seven Street, Industrial Area, Kampala'],
        'phone' => '+256 741 233 333',
        'phone_link' => '+256741233333',
        'email' => 'wellexinteriors@gmail.com',
        'hours' => ['Mon to Fri 8am to 6pm', 'Sat 8am to 1pm'],
    ],

    // Address the contact form is delivered to (falls back to contact.email).
    'contact_recipient' => env('CONTACT_RECIPIENT'),

    // Leave a URL empty to hide that icon.
    'social' => [
        'facebook' => ['label' => 'Facebook', 'icon' => 'fab fa-facebook-f', 'url' => 'https://www.facebook.com/sai4ull'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'fab fa-instagram', 'url' => ''],
        'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'fab fa-whatsapp', 'url' => 'https://wa.me/256741233333'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in', 'url' => ''],
        'youtube' => ['label' => 'YouTube', 'icon' => 'fab fa-youtube', 'url' => ''],
        'twitter' => ['label' => 'X (Twitter)', 'icon' => 'fab fa-twitter', 'url' => ''],
    ],

    'nav' => [
        'home' => 'Home',
        'about' => 'About',
        'services.index' => 'Services',
        'projects' => 'Projects',
        'contact' => 'Contact',
    ],

    // Services listed in the footer.
    'footer_services' => [
        'residential' => 'Residential Interiors',
        'office' => 'Office Furniture',
        'kitchen' => 'Kitchens & Wardrobes',
        'gypsum' => 'Gypsum Ceilings',
        'aluminium' => 'Aluminium & Partitioning',
        'construction' => 'Building & Construction',
    ],

    // One entry per /services/{slug} page. Images are relative to public/assets/img.
    'services' => [
        'residential' => [
            'hero' => 'projects/nilesh/1.jpg',
            'title' => 'Residential design',
            'description' => 'Personalized residential interior design, spatial planning, furniture selection, and lighting solutions to create stunning homes by Wellex Interiors.',
            'heading' => 'Stunning Home Transformations',
            'paragraphs' => [
                'Wellex Interiors transforms houses into beautiful, personalized homes. We handle comprehensive space planning, custom color coordination, bespoke furniture design, architectural lighting layouts, and custom finishes to create comfortable, practical, and visually stunning spaces.',
                'Whether renovating an urban apartment or designing a large family villa, we tailor our layouts to suit your daily habits and preferences. Our team coordinates colors, select premium textiles, and manage every stage of the fitout to deliver an exquisite finish.',
            ],
            'features' => [
                'Custom Color & Texture Guides' => 'We craft tailored palettes combining wall finishes, flooring, and textiles for a unified aesthetic.',
                'Space & Traffic Optimization' => 'We arrange furniture layouts to optimize movement patterns, natural lighting, and daily utility.',
            ],
            'highlights' => ['Personalized Design Schemes', 'High Attention to Detail', 'Master Builders & Artisans', 'Turn-key Interior Fitout'],
            'images' => ['gallery/residential1.png', 'gallery/residential2.png'],
        ],
        'office' => [
            'hero' => 'projects/astra/1.jpg',
            'title' => 'Offices furniture',
            'description' => 'Custom ergonomic office furniture solutions including workstations, executive desks, conference tables, and modern reception setups by Wellex Interiors.',
            'heading' => 'Professional Workspace Furniture',
            'paragraphs' => [
                'Wellex Interiors designs, manufactures, and installs bespoke office furniture systems. We offer custom ergonomic workstations, executive desks, conference tables, sleek reception counters, and space-saving modular filing systems configured to enhance collaborative workspaces.',
                'Every piece of furniture is engineered to balance modern visual appeal with long-term utility. We combine durable structural frames with elegant finishes, integrated power outlets, and clean wire routing, creating a professional workspace that supports focus and productivity.',
            ],
            'features' => [
                'Ergonomic Layouts' => 'Desk clearances, task seating parameters, and monitor heights set according to modern orthopedic guidelines.',
                'Integrated Cable Management' => 'Keeps wires hidden using built-in desk grommets, under-desk cable baskets, and vertical spine pathways.',
            ],
            'highlights' => ['Ergonomic Engineering', 'Prompt Office Setup', 'Scratch-Resistant Tops', 'Dynamic Workspace Flow'],
            'images' => ['gallery/office1.png', 'gallery/office2.png'],
        ],
        'kitchen' => [
            'hero' => 'projects/sameera/1.jpg',
            'title' => 'Kitchen cabinets, wardrobes & beds',
            'description' => 'Premium bespoke joinery and custom carpentry services including modern kitchen cabinets, custom wardrobes, and solid beds by Wellex Interiors.',
            'heading' => 'Premium Custom Joinery',
            'paragraphs' => [
                'Wellex Interiors design and construct bespoke furniture systems that elevate home living. Our custom joinery services include designing and manufacturing premium kitchen cabinets, stylish built-in wardrobes, and hand-crafted bed frames tailored to fit your bedroom layout.',
                'We craft our furniture using selected seasoned hardwoods, high-density fiberboards (HDF), and premium scratch-resistant laminates. We integrate soft-close hinges, heavy-duty drawer runners, and clever storage organizer inserts to combine daily usability with outstanding visual design.',
            ],
            'features' => [
                'Custom Space Optimization' => 'Every wardrobe, kitchen drawer, and bed storage compartment is configured to maximize your usable floor space.',
                'Robust Soft-Close Hardware' => 'Outfitted with modern soft-close drawers and cupboard hinges that operate silently and prevent wear.',
            ],
            'highlights' => ['Custom Wood Craftsmanship', 'Perfect Structural Alignment', 'Durable Hardwood Choices', 'Smart Storage Planning'],
            'images' => ['gallery/kitchen1.png', 'gallery/kitchen2.png'],
        ],
        'gypsum' => [
            'hero' => 'projects/luzira/1.jpg',
            'title' => 'Gypsum ceiling',
            'description' => 'Premium gypsum board ceiling design and installation services. From elegant multi-level designs to modern recessed lighting troughs by Wellex Interiors.',
            'heading' => 'Elegant Ceiling Artistry',
            'paragraphs' => [
                'Wellex Interiors offers outstanding design and installation services for gypsum board ceilings. Gypsum ceilings represent a versatile solution for introducing complex spatial layers, stepped levels, ambient lighting integration, and architectural character to both residential properties and corporate spaces.',
                'Using premium moisture-resistant gypsum boards and sturdy galvanized steel suspension channels, we ensure structurally sound overhead features. Our master plasterers achieve a perfectly smooth joint-free finish, making your ceiling a pristine canvas ready for custom light fixtures and paint.',
            ],
            'features' => [
                'Creative Layouts' => 'Designed with customized steps, shadow lines, cornices, and integrated light troughs.',
                'Thermal & Acoustic Insulation' => 'Optionally lined with fiberglass or rockwool insulation to keep spaces cool and quiet.',
            ],
            'highlights' => ['Seamless Plastering', 'Precision Alignments', 'High Grade Materials', 'Full Light Integration'],
            'images' => ['gallery/gypsum.png', 'gallery/gypsum2.png'],
        ],
        'suspended' => [
            'hero' => 'projects/spj/1.jpg',
            'title' => 'Suspended ceiling',
            'description' => 'Grid-based acoustic suspended ceiling systems for commercial and office interiors by Wellex Interiors. Provides easy access to utilities and superior acoustic dampening.',
            'heading' => 'Modern Commercial Ceilings',
            'paragraphs' => [
                'Wellex Interiors installs grid-based acoustic suspended ceiling systems for offices, commercial complexes, and retail centers. These ceilings combine absolute functionality with a clean visual grid pattern, offering an efficient solution for public and private spaces.',
                'Suspended ceilings hide overhead wiring, piping, and HVAC ductwork while keeping them easily accessible. Each tile can be lifted out of the metal framework, allowing maintenance teams to access utilities without damaging the structure.',
            ],
            'features' => [
                'Acoustic Panels' => 'Constructed with mineral fiber or glass wool panels that absorb sound and control echo in busy office areas.',
                'Rust-Proof Framework' => 'Layed on hot-dip galvanized steel grid T-bars to resist moisture and prevent structural sag over time.',
            ],
            'highlights' => ['High Sound Absorption', 'Fast, Clean Installation', 'Fire-Retardant Options', 'Accessible Utility Grid'],
            'images' => ['gallery/suspended.png', 'gallery/suspended2.png'],
        ],
        'aluminium' => [
            'hero' => 'projects/rainbow/1.jpg',
            'title' => 'Aluminium doors, windows, partitioning & cladding',
            'description' => 'Custom design, fabrication, and installation of durable aluminium doors, windows, structural glazing, office partitioning, and exterior cladding by Wellex Interiors.',
            'heading' => 'High-Quality Aluminium Solutions',
            'paragraphs' => [
                'Wellex Interiors specializes in the custom design, fabrication, and installation of durable aluminium systems. From modern doors and windows to complex structural glazing, functional office partitioning, and sleek exterior cladding, we deliver premium architectural metalwork for commercial and residential buildings across Uganda.',
                'We construct our systems using heavy-duty, corrosion-resistant profiles and high-spec glass options. This ensures that every installation provides excellent acoustic dampening, weatherproofing, structural strength, and outstanding aesthetic longevity.',
            ],
            'features' => [
                'Custom Profiles & Finishes' => 'Choose from powder-coated, anodized, or wood-grain finishes to match your architectural vision.',
                'Expert Fitment' => 'Our installation teams guarantee precise framing alignment, smooth operations, and watertight sealing.',
            ],
            'highlights' => ['100% Quality Guarantee', 'On-time Project Delivery', 'Professional Technicians', 'Turn-key Fitouts'],
            'images' => ['gallery/services1.png', 'gallery/services11.png'],
        ],
        'construction' => [
            'hero' => 'projects/jesani/1.jpg',
            'title' => 'Building and Construction',
            'description' => 'Professional civil works, structural additions, and building renovation services from planning to turn-key completion by Wellex Interiors.',
            'heading' => 'Reliable Civil & Building Construction',
            'paragraphs' => [
                'Wellex Interiors provides comprehensive civil works, building extensions, structural renovations, and turn-key residential and commercial construction. We manage building projects safely from structural engineering through foundations to structural shell and interior finishing.',
                'We emphasize strict safety protocols, building code compliance, and excellent structural engineering. Working closely with architects and site inspectors, we manage schedules, supply lines, and subcontractor trades to deliver projects on-time and within budget.',
            ],
            'features' => [
                'Turn-Key Project Management' => 'We direct building layouts, structural framing, concrete works, masonry, roofing, and utilities under unified site management.',
                'Extensions & Renovations' => 'We safely execute structural wall removals, room expansions, building upgrades, and exterior remodels.',
            ],
            'highlights' => ['Engineered Structural Integrity', 'Efficient Site Coordination', 'Fully Insured Construction', 'Transparent Cost Estimates'],
            'images' => ['gallery/Buiding and Construcion.png', 'gallery/buidling.png'],
        ],
        'wallpaper' => [
            'hero' => 'projects/sameera/2.jpg',
            'title' => 'Wall papers, painting & decorative painting',
            'description' => 'Professional wallpaper installation, wall painting, and custom decorative finishes by Wellex Interiors. Transform your walls into stunning design statements.',
            'heading' => 'Premium Wall Finishes',
            'paragraphs' => [
                'Wellex Interiors provides premium wall styling solutions. We offer high-durability wallpaper installation, professional room painting, and custom decorative faux and accent painting to transform plain walls into beautiful architectural design statements.',
                'We pay careful attention to wall surface preparation, repairing surface cracks, and applying quality primers. This meticulous process ensures bubble-free wallpaper installation and a uniform, rich color tone on all painted surfaces.',
            ],
            'features' => [
                'Wide Selection of Patterns' => 'Choose from textured, geometric, classical, metallic, or custom-printed wallpapers.',
                'Textured Accent Walls' => 'We create beautiful custom plaster effects, stucco, metallic glazes, and bold feature walls.',
            ],
            'highlights' => ['Seamless Wallpaper Hanging', 'Odor-Free Paint Options', 'Meticulous Surface Prep', 'Clean, Mess-Free Execution'],
            'images' => ['gallery/wallpaper1.png', 'gallery/wallpaper2.png'],
        ],
        'railing' => [
            'hero' => 'projects/kololo/3.jpg',
            'title' => 'Railing',
            'description' => 'Custom stainless steel, aluminium, and glass railing systems for balconies, staircases, and decks by Wellex Interiors. Combining safety and clean modern style.',
            'heading' => 'Modern Architectural Railings',
            'paragraphs' => [
                'Wellex Interiors customizes and installs stainless steel, aluminium, and structural glass railing systems. We construct architectural railings for staircases, balconies, elevated decks, and commercial walkways, providing robust safety barriers with a modern design feel.',
                'We construct our railings using grade-304 or grade-316 stainless steel for excellent corrosion resistance, or tempered safety glass panels for an open, unobstructed view. Every installation is securely anchored to concrete or structural framing to meet all building safety standards.',
            ],
            'features' => [
                'Wide Hardware Choice' => 'Choose between round or square stainless steel pipes, wood-capped handrails, or frameless glass standoff systems.',
                'Secure Structural Anchoring' => 'We anchor all posts and glass shoe profiles using heavy-duty expansion anchors or chemical epoxy anchoring systems.',
            ],
            'highlights' => ['Grade-304 & 316 Stainless Steel', 'Certified Structural Anchoring', 'Compliant Barrier Safety', 'Crystal Clear Balcony Views'],
            'images' => ['gallery/railing.png'],
        ],
        'bathroom' => [
            'hero' => 'projects/bunamaya/1.jpg',
            'title' => 'Bathroom shower cabin',
            'description' => 'Custom tempered glass shower cabins, shower enclosures, partitions, and hardware installations by Wellex Interiors. Elegant, watertight bathroom designs.',
            'heading' => 'Modern Glass Shower Cabins',
            'paragraphs' => [
                'Wellex Interiors designs and installs premium tempered glass shower cabins, shower enclosures, bath screens, and custom partition systems. We build modern, watertight bathroom fixtures that deliver elegant spatial flow and premium daily utility.',
                'We construct our enclosures using heavy-gauge safety glass (typically 8mm to 10mm tempered glass) paired with high-durability stainless steel or brass fittings. This ensures structurally safe performance, easy-to-clean glass surfaces, and excellent water containment.',
            ],
            'features' => [
                'Custom Glass Layouts' => 'Choose between sliding glass mechanisms, corner swing doors, frameless partitions, or frosted privacy treatments.',
                'Waterproof Hardware' => 'Fitted with corrosion-resistant hinges, stabilizers, magnetic profiles, and custom seals that stop leaks.',
            ],
            'highlights' => ['Heavy Safety Tempered Glass', 'Precise Water Containment', 'Rust-Resistant Fittings', 'Elegant Frameless Designs'],
            'images' => ['gallery/BIRTHROOM.png', 'gallery/2.png'],
        ],
    ],

];
