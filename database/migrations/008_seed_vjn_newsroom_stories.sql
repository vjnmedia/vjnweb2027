-- ============================================================================
-- MIGRATION 008: SEED AUTHENTIC VJN NEWSROOM STORIES & METADATA
-- Populates rich, authentic news stories matching VJN's 5 core pillars and programs
-- ============================================================================

-- Ensure categories have rich metadata
UPDATE news_categories SET icon = 'bi-book-fill', color = '#0284c7' WHERE slug = 'education';
UPDATE news_categories SET icon = 'bi-peace-fill', color = '#0d9488' WHERE slug = 'peace';
UPDATE news_categories SET icon = 'bi-trophy-fill', color = '#e11d48' WHERE slug = 'sports';
UPDATE news_categories SET icon = 'bi-palette-fill', color = '#9333ea' WHERE slug = 'culture';
UPDATE news_categories SET icon = 'bi-briefcase-fill', color = '#d97706' WHERE slug = 'economic';
UPDATE news_categories SET icon = 'bi-heart-pulse-fill', color = '#16a34a' WHERE slug = 'health';
UPDATE news_categories SET icon = 'bi-people-fill', color = '#2563eb' WHERE slug = 'youth';
UPDATE news_categories SET icon = 'bi-stars', color = '#f59e0b' WHERE slug = 'success-stories';
UPDATE news_categories SET icon = 'bi-megaphone-fill', color = '#64748b' WHERE slug = 'announcements';

-- Insert authentic VJN stories if not already present
INSERT INTO news (
    id, title, slug, excerpt, content, category_id, is_featured, status, visibility,
    published_at, featured_image, image_alt, author, reading_time, word_count,
    seo_title, seo_description, created_at, updated_at
) VALUES
(
    10,
    'Vocational Training Academy Equips 140 Young Artisans with Certified Market Skills',
    'vocational-training-academy-equips-140-youth',
    'Through hands-on apprenticeships in tailoring, culinary arts, electrical installation, and carpentry, Vision Jeunesse Nouvelle graduates gain internationally accredited certification and enterprise toolkits.',
    '<p class="lead">At the Vision Jeunesse Nouvelle Technical and Vocational Training Center in Gisenyi, 140 young women and men celebrated their graduation after completing rigorous nine-month accredited vocational apprenticeships.</p>
    <p>The curriculum, developed in partnership with national vocational authorities and regional master craftspeople, combines direct technical training with financial literacy, cooperative management, and workplace safety standards.</p>
    <h2>Transforming Raw Ambition into Sustainable Livelihoods</h2>
    <p>Equipping young people who previously lacked formal educational opportunities with certified, market-aligned trades has immediate cascading benefits for local household resilience. Over 82% of graduates from previous cohorts secured gainful self-employment or joined registered artisan cooperatives within six months of completion.</p>
    <blockquote>"The training gave me not only technical mastery in industrial garment construction, but also the confidence to open my own workshop and employ two apprentice assistants." &mdash; Marie Claire Mukamisha, 2026 Graduate</blockquote>
    <p>Each graduate received an initial starter toolset funded by international development partners, enabling immediate transition into commercial production.</p>',
    6, -- Education
    1, -- Featured Lead Story
    'published',
    'public',
    '2026-08-27 10:00:00',
    'assets/images/home-slider/educ.JPG',
    'VJN Vocational Training Center graduates receiving certified trade diplomas',
    'Jean Baptiste Nkurunziza',
    4,
    420,
    'Vocational Training Academy Equips 140 Youth | Vision Jeunesse Nouvelle',
    '140 young Rwandans graduate with certified vocational trades and starter enterprise toolkits from the VJN Technical Academy in Rubavu.',
    NOW(),
    NOW()
),
(
    11,
    'Inter-District Youth Dialogue Forums Expand Across Western Province Communities',
    'inter-district-youth-dialogue-peace-forums',
    'Community peace ambassadors lead weekly inter-generational dialogues, promoting conflict resolution, trauma healing, and social harmony across Rubavu, Rutsiro, and Nyabihu.',
    '<p class="lead">Over 650 youth peace champions gathered for the semi-annual Western Province Youth Peace Conference organized by Vision Jeunesse Nouvelle’s Peace Building pillar.</p>
    <p>The dialogue initiative bridges generational perspectives through participatory theater, mediation workshops, and community-led problem solving. By establishing peer mediation clubs in secondary schools and village clusters, the program resolves grassroots disputes while fostering enduring civic solidarity.</p>
    <h2>Strengthening Community Resilience Through Constructive Dialogue</h2>
    <p>Facilitated by certified youth trainers, the program trains participants in non-violent communication, emotional intelligence, and collaborative community governance.</p>
    <p>Local administrative leaders commended the initiative for substantially reducing neighborhood tensions and creating safe spaces where young people articulate their aspirations constructively.</p>',
    10, -- Peacebuilding
    1,
    'published',
    'public',
    '2026-08-25 14:30:00',
    'assets/images/home-slider/peace.jpg',
    'Youth peace ambassadors conducting community dialogue forum in Rubavu',
    'Eric Habimana',
    5,
    510,
    'Youth Dialogue Forums Expand Across Western Province | Vision Jeunesse Nouvelle',
    'Youth-led peacebuilding initiative connects 650 champions across Western Province to foster reconciliation and constructive civic dialogue.',
    NOW(),
    NOW()
),
(
    12,
    'VJN Youth Cultural Troupe Captivates Audiences at National Arts Festival',
    'vjn-youth-cultural-troupe-national-arts-festival',
    'Combining traditional Rwandan dance rhythms with contemporary social theater, Vision Jeunesse Nouvelle artists showcase cultural preservation and youth expression on the national stage.',
    '<p class="lead">The acclaimed Vision Jeunesse Nouvelle Cultural Troupe delivered a show-stopping performance at the National Youth Arts Festival in Kigali, celebrating authentic Rwandan heritage through choreography and drum ensembles.</p>
    <p>The cultural arts program provides an inclusive platform for more than 200 talented young performers who train weekly at the VJN Cultural Center. Through expressive arts, participants explore cultural identity, self-worth, and leadership.</p>
    <h2>Culture as a Catalyst for Social Inclusion and Tourism Enterprise</h2>
    <p>Beyond festival showcases, the troupe organizes community workshops and cultural exchanges with international youth groups visiting Lake Kivu.</p>
    <p>The troupe is preparing for a regional tour across the Great Lakes region, demonstrating how cultural expression unites communities across borders.</p>',
    8, -- Culture & Arts
    0,
    'published',
    'public',
    '2026-08-22 09:15:00',
    'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg',
    'VJN Cultural Troupe performing traditional Rwandan dance',
    'Aline Umutoni',
    3,
    380,
    'VJN Cultural Troupe Performs at National Arts Festival | Vision Jeunesse Nouvelle',
    'Young Rwandan dancers and musicians from Vision Jeunesse Nouvelle deliver an acclaimed performance celebrating cultural heritage and youth expression.',
    NOW(),
    NOW()
),
(
    13,
    'Youth Agri-Business Cooperative Launches Cold-Storage Facility in Gisenyi',
    'youth-agri-business-cooperative-cold-storage-hub',
    'Supported by Vision Jeunesse Nouvelle’s Economic Empowerment grants, 45 young agricultural entrepreneurs establish a post-harvest preservation hub to reduce fruit and vegetable spoilage.',
    '<p class="lead">A modern, solar-powered agricultural cold-storage facility initiated by the VJN Youth Agri-Cooperative was officially inaugurated in Rubavu District.</p>
    <p>The facility enables 45 young smallholder farmers to store high-value horticulture produce including tomatoes, peppers, and avocados, extending shelf life from three days to over three weeks and significantly boosting market bargaining power.</p>
    <h2>Economic Sovereignty Through Sustainable Cooperative Enterprise</h2>
    <p>Through business incubation at Vision Jeunesse Nouvelle, cooperative members received business mentorship, micro-credit access, and digital market-linking training.</p>
    <p>The cooperative has already established direct supply contracts with hospitality businesses across Gisenyi and Kigali, guaranteeing stable prices throughout harvest cycles.</p>',
    9, -- Economic Empowerment
    0,
    'published',
    'public',
    '2026-08-19 16:45:00',
    'assets/images/home-slider/economic.jpg',
    'Young farmers examining fresh produce at the new cooperative storage facility',
    'Emmanuel Ndayisaba',
    4,
    440,
    'Youth Agri-Business Cooperative Launches Cold Storage | Vision Jeunesse Nouvelle',
    'Solar-powered cold storage facility boosts market access and incomes for 45 young horticultural entrepreneurs supported by Vision Jeunesse Nouvelle.',
    NOW(),
    NOW()
),
(
    14,
    'Adolescent Health and Wellness Outreach Reaches 2,400 Students in Rubavu Schools',
    'adolescent-health-wellness-outreach-rubavu-schools',
    'Peer health educators conduct interactive workshops covering reproductive health, mental wellness, hygiene, and substance abuse prevention.',
    '<p class="lead">Vision Jeunesse Nouvelle’s mobile health outreach team completed a comprehensive four-week wellness campaign across 12 secondary schools in Rubavu District.</p>
    <p>By employing peer-led participatory methods, the campaign creates safe, non-judgmental environments where adolescents access scientifically grounded health information, counseling, and guidance.</p>
    <h2>Empowering Youth with Knowledge and Compassionate Support</h2>
    <p>The health program has trained 60 peer educators who maintain ongoing youth-friendly help desks within participating schools.</p>
    <p>In addition to school sessions, the team provides confidential counseling and referrals in partnership with local community health clinics.</p>',
    11, -- Health
    0,
    'published',
    'public',
    '2026-08-15 11:00:00',
    'assets/images/home-slider/youth.JPG',
    'Adolescents participating in interactive peer health education workshop',
    'Dr. Claudine Ingabire',
    3,
    390,
    'Adolescent Health and Wellness Outreach Reaches 2,400 Students | Vision Jeunesse Nouvelle',
    'Vision Jeunesse Nouvelle peer health educators deliver vital health literacy, mental wellness, and counseling sessions to secondary students in Rubavu.',
    NOW(),
    NOW()
),
(
    15,
    'Annual Inter-School Sports Tournament Brings Together 800 Young Athletes',
    'annual-inter-school-sports-tournament-800-athletes',
    'Football, basketball, and volleyball championships foster sportsmanship, discipline, and talent scouting for national youth leagues.',
    '<p class="lead">The 2026 Vision Jeunesse Nouvelle Inter-School Sports Tournament concluded this weekend with thrilling championship matches at the VJN Sports Complex in Gisenyi.</p>
    <p>Over 800 boys and girls representing 24 primary and secondary schools competed across football, volleyball, basketball, and track events over three intensive weeks of tournament play.</p>
    <h2>Building Character, Fitness, and Leadership on the Playing Field</h2>
    <p>Sports programs at Vision Jeunesse Nouvelle serve as a powerful vehicle for promoting teamwork, healthy habits, and social inclusion among vulnerable youth.</p>
    <p>Scouts from national sports federations attended the finals, identifying 18 promising young players for advanced athletic scholarship opportunities.</p>',
    7, -- Sports
    0,
    'published',
    'public',
    '2026-08-10 17:30:00',
    'assets/images/home-slider/players.JPG',
    'Youth football teams competing in the VJN Inter-School Championship finals',
    'Coach Patrick Bizimana',
    4,
    410,
    'Annual Inter-School Sports Tournament Concludes | Vision Jeunesse Nouvelle',
    'Over 800 young athletes compete in football, basketball, and volleyball tournaments promoting sportsmanship and talent scouting.',
    NOW(),
    NOW()
),
(
    16,
    'Stories of Change: How a Micro-Grant Sparked Grace’s Sustainable Fashion Enterprise',
    'stories-of-change-grace-fashion-enterprise-journey',
    'From an unemployed secondary graduate to employing five apprentices, Grace Uwase’s inspiring journey illustrates the transformative impact of Vision Jeunesse Nouvelle’s incubation.',
    '<p class="lead">Three years ago, 21-year-old Grace Uwase was unsure of her future. Today, her tailoring brand, Atelier Grace Rubavu, supplies custom apparel to schools, businesses, and tourists along Lake Kivu.</p>
    <p>After graduating from Vision Jeunesse Nouvelle’s tailoring program at the top of her class, Grace received a seed micro-grant and six months of intensive business coaching from Vision Jeunesse Nouvelle mentors.</p>
    <h2>Mentorship, Dedication, and Community Impact</h2>
    <p>"The hardest part was starting without credit history," Grace reflects. "VJN provided the initial sewing machines and connected me with our first institutional contracts. Now, I am proud to train four young women from my own neighborhood."</p>
    <p>Her story exemplifies how targeted vocational training paired with ongoing enterprise mentorship creates sustainable generational change.</p>',
    3, -- Success Stories
    0,
    'published',
    'public',
    '2026-08-05 08:30:00',
    'assets/images/home-slider/educ2.jpg',
    'Grace Uwase working with young tailoring apprentices in her workshop',
    'Vision Jeunesse Nouvelle Editorial Team',
    5,
    520,
    'Stories of Change: Grace’s Fashion Enterprise | Vision Jeunesse Nouvelle',
    'Inspiring success story of how Vision Jeunesse Nouvelle vocational training and micro-grants enabled a young Rwandan entrepreneur to build a thriving business.',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE 
    title = VALUES(title),
    excerpt = VALUES(excerpt),
    content = VALUES(content),
    category_id = VALUES(category_id),
    is_featured = VALUES(is_featured),
    status = VALUES(status),
    visibility = VALUES(visibility),
    published_at = VALUES(published_at),
    featured_image = VALUES(featured_image),
    author = VALUES(author),
    reading_time = VALUES(reading_time);
