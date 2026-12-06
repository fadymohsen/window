<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'window-adv-tv-theatre-marquee-signage-riyadh';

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
            'title'            => 'Window Advertising Agency Contributes to the Visual Identity of the TV Theatre at the Saudi Broadcasting Authority',
            'description'      => $this->getEnglishContent(),
            'keywords'         => 'TV theatre marquee signage Riyadh,Saudi Broadcasting Authority signage,classic theatre marquee design,window advertising agency,dimensional lettering Riyadh,LED illuminated signage,heritage building signage Saudi Arabia,3D signage Riyadh',
            'meta_title'       => 'TV Theatre Marquee Signage at the Saudi Broadcasting Authority | Window',
            'meta_description' => 'Window Advertising Agency designed and fabricated the TV Theatre signage at the Saudi Broadcasting Authority building in Riyadh — a classic design inspired by historic theatre marquee signage, built with modern LED and fabrication techniques.',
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

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if ($blog) {
            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->delete();
        }
    }

    private function getEnglishContent(): string
    {
        return <<<'HTML'
<blockquote>
<h3>A classic design with a modern spirit, honoring the building's heritage</h3>
<p>In a step that blends the authenticity of the place with modern execution, <strong>Window Advertising Agency</strong> was proud to contribute part of the development and renovation work at the Saudi Broadcasting Authority building in the Al-Washm district of Riyadh — one of the buildings tied to the history and long journey of Saudi media. Window's contribution took the form of designing and fabricating the signage for the TV Theatre, built around a design concept drawing on the classic character of historic theatre signage, reinterpreted through a modern lens that merges the aesthetics of classic design with contemporary fabrication and lighting techniques.</p>
</blockquote>

<p>This wasn't simply a matter of producing a conventional identification sign. The goal was to design a visual element that evokes the memory of storied theatres, reflects the historical value of the place, and presents it with an elegant look that fits the renovation work underway at the building.</p>

<h2>About the Saudi Broadcasting Authority Building and the Renovation Project</h2>

<p>The Saudi Broadcasting Authority building sits in Al-Washm, one of Riyadh's oldest districts and one most closely tied to the country's government and media institutions over the decades. With its studios and theatres — including the TV Theatre — the building carries part of the memory of Saudi media since its early days, as one of the sites that witnessed the evolution of broadcasting and television production in the Kingdom.</p>

<p>As part of the building's ongoing renovation, a sensitive visual element like the theatre's signage had to be handled with particular care. The goal wasn't simply a more modern-looking replacement, but a sign that respects the place's history while still meeting modern requirements in materials, lighting, and fabrication — a different design approach than Window would take with an ordinary commercial sign.</p>

<h2>A Design Inspired by Historic Theatre Marquee Signage</h2>

<p>The idea behind the sign drew on the theatre marquee style — one of the most recognized forms of signage historically tied to the façades of theatres and cinemas.</p>

<p>This style emerged and developed alongside the spread of modern theatres and picture houses in the late 19th and early 20th centuries, then gained a distinctive visual presence as electric signage advanced through the early decades of the 20th century.</p>

<p>Marquee signs were originally used to advertise plays, films, and theatre names, and were distinguished by dimensional lettering, striking geometric compositions, decorative frames, and lighting that turned the sign into a prominent architectural feature on a building's façade.</p>

<p>As electric lighting spread, these signs evolved into part of a theatre's visual identity, no longer just a way to display a name, but a distinctive mark expressing the place's character. The concept Window executed draws its aesthetics from this visual heritage, reshaped to suit the TV Theatre's identity and this storied building.</p>

<h2>How the Design Merged Classic Character with Modern Technique</h2>

<p>The design challenge was preserving the visual feel of old theatre signage without simply copying a historical shape or relying on outdated techniques. The concept was built on combining a classic look with modern fabrication and lighting, through a set of design elements:</p>

<ol>
<li><strong>Dimensional Lettering</strong> — Using raised, three-dimensional letterforms styled after the lettering found on classic theatre signage, to create a clear visual presence and a sense of depth and authenticity.</li>
<li><strong>Classic Signage Composition</strong> — Drawing on the shapes and details that made historic theatre signage distinctive, in overall layout and how the theatre's name is featured, giving the sign a historical character without reading as a literal copy.</li>
<li><strong>Modern LED Lighting</strong> — Using LED technology to deliver an elegant, balanced lighting effect that preserves the classic look, while taking advantage of contemporary lighting's flexibility in brightness, color, and lifespan.</li>
<li><strong>Modern Materials &amp; Fabrication Techniques</strong> — Employing modern materials and manufacturing techniques to achieve finishing quality and precise detail, while preserving the design form that evokes the traditional character of theatre signage.</li>
<li><strong>Harmony with the Building's Identity</strong> — Accounting for the building's character and history so the sign reads as an integrated part of the TV Theatre's overall visual scene, not as an advertising element detached from the place's character.</li>
</ol>

<h2>The Theatre Marquee: When a Sign Becomes Part of a Place's Memory</h2>

<p>Historic marquee signage blends advertising, architecture, and visual identity all at once — theatre façades once used illuminated lettering, raised signage, and decorative frames to draw attention and introduce both the venue and the shows it hosted. These patterns remain present in theatre renovations around the world today, carrying an aesthetic value tied to the memory of cinema and twentieth-century commercial architecture.</p>

<p>This is why drawing on this style for the TV Theatre matters: a classic character isn't only about aesthetics — it carries a visual message that speaks to the building's history and its place in Saudi media memory.</p>

<h2>Why Updating Historic Buildings Needs a Specialized Design Vision</h2>

<p>Development projects tied to historic and institutional buildings differ from ordinary commercial signage work. The challenge isn't limited to picking a suitable material or lighting technology — it extends to understanding the character and symbolic value of the place before any design work begins. Here, the sign isn't a standalone advertising element; it's part of the building's own visual identity, and any misstep in proportion, material, or lighting risks stripping the place of character built up over many years.</p>

<p>That's why projects tied to historic buildings, as with the TV Theatre's signage, need a vision that goes beyond conventional execution — one that understands the place's value and uses design, materials, and lighting to honor the spirit of the past while drawing on the capabilities of the present, rather than settling for an off-the-shelf solution that overlooks what makes the building distinct.</p>

<h2>Window Advertising Agency: Experience in Fabricating Distinctive Signage</h2>

<p>This contribution reflects Window's experience of more than 25 years in advertising design, fabrication, and execution, offering solutions in commercial and architectural signage, dimensional lettering, illuminated signs, and visual identity for buildings. Window's services in this area include:</p>

<ul>
<li>Designing and fabricating outdoor and indoor signage</li>
<li>Producing dimensional and raised lettering (3D Signage)</li>
<li>Fabricating illuminated signage using LED technology</li>
<li>Producing signage for buildings, facilities, and installations</li>
<li>Designing and executing signage with a classic or heritage character</li>
<li>Fabricating signage for theatres, reception areas, and entrances</li>
<li>Producing façade signage, identification signs, and wayfinding signs</li>
<li>Developing design concepts and turning them into executable advertising products</li>
</ul>

<p>The agency studies the architectural and visual character of each project to choose the right design, materials, and lighting, balancing aesthetics, function, and execution quality. That methodology shows clearly here — the goal was never an off-the-shelf sign from a general catalog, but a design concept specific to the building and its history, translated into a high-quality finished product.</p>

<h2>From the Elegance of the Past to the Technology of the Present</h2>

<p>Window Advertising Agency takes pride in its contribution to this part of the development work at the Saudi Broadcasting Authority building, and values having played a role in producing a visual element that draws on the theatre's history while presenting it in a contemporary way. Projects tied to historic buildings need a vision that goes beyond conventional execution — one that understands the place's value and uses design, materials, and lighting to honor the spirit of the past while drawing on the capabilities of the present.</p>

<h2>Frequently Asked Questions on Signage for Historic &amp; Heritage Buildings</h2>

<h3>Can Window design signage inspired by a historic style for a heritage or institutional building?</h3>
<p>Yes — the agency studies a building's architectural and historical character before designing, then develops a visual concept inspired by a specific historic style, such as theatre marquee signage, reinterpreted with modern materials.</p>

<h3>What's the difference between a standard classic-style sign and a marquee-inspired design?</h3>
<p>A standard classic sign usually relies on a generic old-fashioned look, while a marquee-inspired design draws on specific elements — dimensional lettering, geometric composition, decorative frames, and lighting — giving it an architectural presence, not just an advertising one.</p>

<h3>Is LED lighting suitable for signage with a classic character?</h3>
<p>Yes. Modern LED technology delivers an elegant, balanced effect that preserves a design's classic spirit, while offering control over brightness, color, and a far longer working life than traditional lighting.</p>

<h3>How does Window preserve a building's identity when designing new signage for it?</h3>
<p>By studying the building's character before design work begins, and choosing materials and lighting that align with it — so the new sign reads as part of the place's identity rather than an element imposed on it.</p>

<blockquote>
<h3>Looking for a Company Specialized in Designing &amp; Fabricating Distinctive Signage?</h3>
<p>If you're looking for a signage company in Riyadh capable of producing classic or heritage-style signage, LED illuminated signs, or dimensional and raised lettering for a building, facility, or theatre, Window brings more than 25 years of experience studying each project's identity and fabricating the signage that fits it — from concept through installation, for any building, whatever its historical value or scale.</p>
<p><a href="https://windowadv.com/en/contacts">Contact us for a quote</a></p>
</blockquote>
HTML;
    }
};
