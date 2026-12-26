<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'ramadan-decorations-riyadh-2027';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $exists = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'en')
            ->exists();

        $data = [
            'title'            => 'Ramadan Decorations Riyadh 2027 | Lanterns, Crescent & 3D Display Fabrication',
            'description'      => $this->getContent(),
            'keywords'         => 'Ramadan decorations Riyadh,Ramadan 2027 decorations,Ramadan lanterns 2027,Ramadan crescent decoration,Ramadan event setup Saudi Arabia,Ramadan display stands,Ramadan corner setup',
            'meta_title'       => 'Ramadan Decorations Riyadh 2027 | Lanterns, Crescent & 3D Displays | Window',
            'meta_description' => 'Custom Ramadan decoration setup in Riyadh: design and fabrication of lanterns, crescent sculptures, 3D displays and corner setups for companies, government entities and events across Saudi Arabia.',
        ];

        if ($exists) {
            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->update($data);
        } else {
            DB::table('blog_translations')->insert(array_merge($data, [
                'blog_id' => $blog->id,
                'locale'  => 'en',
            ]));
        }
    }

    public function down(): void {}

    private function getContent(): string
    {
        return <<<'HTML'
<blockquote>
<p>As Ramadan 2027 approaches, companies, institutions, government entities, and commercial centres across Saudi Arabia begin preparing to welcome the holy month with distinctive, creative Ramadan atmospheres. Whether you are looking for Ramadan decoration setup in Riyadh, bespoke lantern and crescent fabrication, or large-scale 3D display sculptures, <strong>Window Advertising Agency</strong> delivers end-to-end creative solutions — from concept and design through manufacturing and on-site installation.</p>
</blockquote>

<p>We transform ordinary spaces into extraordinary Ramadan environments for corporations, government bodies, hospitality venues, and events across Riyadh and the wider Kingdom of Saudi Arabia.</p>

<h2>Ramadan Decoration Ideas for 2027</h2>

<p>Ramadan décor continues to evolve, with large-scale sculptures, illuminated lanterns, and glowing crescent installations becoming defining features of event setups and commercial spaces. Key ideas we can bring to life include:</p>

<ul>
<li>Large Ramadan 3D sculptures in custom designs and sizes.</li>
<li>Ramadan lanterns 2027 in both contemporary and heritage-inspired styles.</li>
<li>Illuminated crescent moon displays with bespoke detailing.</li>
<li>Ramadan corner setups for offices, headquarters, and retail centres.</li>
<li>Decorated entranceways with lanterns, crescents, and sculptural elements.</li>
<li>Wall décor and three-dimensional Ramadan installations.</li>
<li>Branded photography backdrops for events and corporate receptions.</li>
<li>Custom Ramadan décor for exhibitions, conferences, and gala dinners.</li>
</ul>

<p>Achieving a cohesive Ramadan aesthetic depends on colour harmony, the right choice of materials, precision manufacturing, and thoughtful spatial composition — all areas where Window's in-house team brings proven expertise.</p>

<h2>Ramadan Lantern Fabrication 2027</h2>

<p><strong>Ramadan lanterns</strong> are among the most iconic elements of seasonal decoration, ranging from traditionally crafted pieces inspired by heritage design to oversized contemporary installations suited to grand entranceways, event spaces, and commercial venues.</p>

<p>Window designs and manufactures Ramadan lanterns in a wide variety of shapes, scales, and finishes, with the ability to produce fully bespoke pieces aligned with the client's brand identity and venue character. Whether you need oversized decorative lanterns, illuminated statement pieces, or new lantern forms for Ramadan 2027, our team develops the concept and delivers the finished product.</p>

<h2>Ramadan Crescent Moon Displays & Illuminated Sculptures</h2>

<p>The <strong>crescent moon</strong> is one of the most powerful symbols of Ramadan, lending any space an unmistakable character that captures the spirit of the holy month.</p>

<p>We offer full design and fabrication of crescent moon sculptures at any scale, with options for integrated lighting, ornamental detailing, and calligraphic inscriptions — suitable for corporate headquarters, hotel lobbies, shopping malls, and outdoor event venues. Crescent installations can be combined with lanterns and complementary sculptural elements to create a unified decorative composition that draws the eye and delivers a memorable visual experience.</p>

<h2>Ramadan Corner Design & Setup for Companies and Institutions</h2>

<p>The <strong>Ramadan corner</strong> has become a standard feature within corporate offices, government buildings, and hospitality venues — providing a dedicated space that marks the occasion and creates a welcoming atmosphere for employees, visitors, and clients. A well-designed Ramadan corner typically includes:</p>

<ul>
<li>Custom Ramadan-themed backdrops aligned with brand identity.</li>
<li>Crescent and lantern sculptures in appropriate scales.</li>
<li>Branded decorative elements carrying the organisation's logo and visual identity.</li>
<li>Coordinated decorative lighting.</li>
<li>Ramadan hospitality table setup and accessories.</li>
<li>Photography-ready décor elements for social media and event documentation.</li>
</ul>

<p>Each Ramadan corner is designed to fit the available footprint and reflect the organisation's visual identity, with careful attention to details that make the installation cohesive, functional, and visually impactful.</p>

<h2>Ramadan Decorations for Corporate, Government & Event Clients</h2>

<p>Ramadan decoration requirements extend well beyond residential settings. Corporations, ministries, government agencies, commercial centres, and hotels all require Ramadan setups tailored to their scale, brand, and audience — whether through decorated entranceways, branded Ramadan corners, large sculptural installations, or full event venue setup. Window's end-to-end service covers:</p>

<ol>
<li>Site assessment and project scoping.</li>
<li>Creative ideation and design development.</li>
<li>Material selection and fabrication method planning.</li>
<li>Manufacturing of sculptures, lanterns, and decorative elements.</li>
<li>Lighting specification and final detailing.</li>
<li>Delivery, installation, and site handover.</li>
</ol>

<h2>Why Choose Window Agency for Ramadan Setup in Riyadh?</h2>

<p>Partnering with a specialist in Ramadan decoration design and fabrication ensures a cohesive result that balances creative vision with execution quality. Window Advertising Agency brings together:</p>

<ul>
<li>Creative concepts and bespoke ideas tailored to each project.</li>
<li>Custom fabrication of Ramadan sculptures, lanterns, and crescent displays.</li>
<li>A wide range of sizes, forms, and material options.</li>
<li>Rigorous attention to detail and finish quality.</li>
<li>Full-service installation and event setup capability.</li>
<li>Solutions scaled for corporations, institutions, and government entities.</li>
</ul>

<p>Our goal is to deliver Ramadan setups that reflect the identity of the space, elevate the visitor experience, and add lasting aesthetic value to the occasion.</p>

<h2>Book Your Ramadan 2027 Setup Early</h2>

<p>Demand for Ramadan decoration services peaks sharply in the weeks leading up to the holy month. Early planning allows sufficient time for concept development, design approval, fabrication, and installation — ensuring your project is delivered on schedule and to the highest standard.</p>

<p>Whether you need Ramadan lanterns for 2027, crescent and 3D sculpture installations, a branded Ramadan corner, or a full event and venue setup for a corporate or government occasion, Window's team is ready to take your brief from idea to professional execution.</p>

<p style="text-align:center;"><strong>Window Advertising Agency — Riyadh, Saudi Arabia</strong></p>
<p style="text-align:center;">We design, manufacture, and install Ramadan decorations — from concept to professional delivery.</p>
<p style="text-align:center;"><a href="https://windowadv.com/en/contact">Contact Window and start planning your Ramadan 2027 setup</a></p>

<h2>Frequently Asked Questions</h2>

<h3>What Ramadan decoration services does Window Agency provide?</h3>
<p>Window provides design, fabrication, and installation of Ramadan sculptures, lanterns, crescent displays, corner setups, entrance decorations, and full event venue preparation for Ramadan occasions.</p>

<h3>Can lanterns and Ramadan sculptures be made in custom sizes?</h3>
<p>Yes. All lanterns and sculptural elements can be produced in bespoke dimensions and designs to suit the project specifications and available space.</p>

<h3>Do you provide Ramadan decorations for companies and government entities?</h3>
<p>Yes. Our services cover the design and execution of Ramadan decorations for corporations, institutions, government bodies, commercial centres, and events of all scales.</p>

<h3>Can you design and deliver a complete Ramadan corner?</h3>
<p>Yes. We design and install complete Ramadan corners aligned with the client's brand identity and spatial requirements, integrating lanterns, crescent sculptures, backdrops, and decorative accessories.</p>

<h3>Where does Window Agency operate?</h3>
<p>Window is based in Riyadh, Saudi Arabia, and delivers design, fabrication, and installation services for projects and events across the Kingdom.</p>
HTML;
    }
};
