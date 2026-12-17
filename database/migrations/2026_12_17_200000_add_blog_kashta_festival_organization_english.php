<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'window-agency-kashta-festival-organization';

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
            'title'            => 'Organizing National Festivals & Kashta Events in Riyadh | A Practical Guide',
            'description'      => $this->getEnglishContent(),
            'keywords'         => 'national festival organization Riyadh,Kashta event organizer,event production company Saudi Arabia,outdoor festival production Riyadh,window advertising agency',
            'meta_title'       => 'National Festival & Kashta Event Organization Riyadh',
            'meta_description' => 'A practical guide to organizing a national festival or Kashta event in Riyadh: gates and decor, royal tents and hospitality, entertainment, and lighting — based on Window\'s own Kashta Festival project.',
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
<h2>What Makes National Festival Production Different</h2>

<p>National festivals and Kashta events bring together elements that don't usually coexist in one event: grand entrance gates, royal tents with traditional hospitality, folkloric and heritage performances, a full children's entertainment zone, a main stage with professional sound and lighting, and often evening laser lighting. Each of these typically needs a specialized supplier; the real challenge is coordinating all of them under one production team so the event comes out with a consistent visual identity from the entrance gate to the last guest leaving.</p>

<h2>Festival Gates and National Decor: Shaping the First Impression</h2>

<p>The entrance gate is the first thing a guest sees, and it sets expectations for the rest of the event. In the Kashta Festival, custom gates with national decor and a unified visual identity extended from the entrance through the event's different zones, including internal wayfinding signage and decor elements along the main walkways.</p>

<h2>Royal Tents and Traditional Hospitality</h2>

<p>Royal tents with traditional Saudi hospitality seating are a core element of any national Kashta, and need careful coordination between interior design (furnishings, carpets, interior lighting) and their placement within the overall site plan. The Kashta Festival also included food trucks and coffee kiosks presenting local culinary heritage in a modern format.</p>

<h2>Folkloric Performances and Cultural Entertainment</h2>

<p>Saudi folkloric performances (such as Al-Ardah) and falconry photo opportunities are among the elements that connect guests to local heritage directly and interactively. These performances need precise timing coordination with the main stage program to avoid overlapping with other segments or causing unplanned crowding at a single point in the festival.</p>

<h2>The Children's Entertainment Zone</h2>

<p>A successful family event needs a dedicated children's area away from the main stage: puppet theater, drawing competitions, and interactive costumed characters. In the Kashta Festival, this zone was designed as a complete, self-contained experience, so families could spend time there without needing to constantly return to the main stage.</p>

<h2>The Visual Production: Main Stage, Sound, and Laser Lighting</h2>

<p>The main stage is the heart of a festival's visual production: a sound system that clearly covers the open space, stage lighting that supports folkloric performances, and evening laser lighting that transforms the space entirely after sunset. Royal carpets and elegant furnishing around the stage complete the overall look in the photos and video clips published afterward.</p>

<h2>Kashta Festival Elements: A Full Comparison</h2>

<table>
<thead><tr><th>Element</th><th>Function</th><th>Execution Note</th></tr></thead>
<tbody>
<tr><td>Gates and decor</td><td>First impression</td><td>Visual identity should extend through all walkways, not just the entrance</td></tr>
<tr><td>Royal tents</td><td>Traditional hospitality</td><td>Coordinate placement, furnishings, and interior lighting</td></tr>
<tr><td>Food trucks</td><td>Culinary heritage</td><td>Spread out deliberately to avoid crowding one spot</td></tr>
<tr><td>Folkloric performances</td><td>Cultural entertainment</td><td>Precise scheduling with the main stage program</td></tr>
<tr><td>Children's zone</td><td>Family experience</td><td>A self-contained experience away from the main stage</td></tr>
<tr><td>Sound and lighting</td><td>Overall visual scene</td><td>Laser lighting completely changes the venue's character after dark</td></tr>
</tbody>
</table>

<h2>How Window Set New Standards in National Event Production</h2>

<p>For the Kashta Festival, Window Advertising Agency handled full end-to-end production: design, site planning, infrastructure, entertainment, hospitality, and technical production. That scope of responsibility means managing dozens of sub-suppliers under one management team, against a strict timeline that leaves no room for delay in an event with a fixed date and a large public audience.</p>

<blockquote>
<p><strong>Why this matters to a decision-maker:</strong> The organizing body (Riyadh Municipality, in this case) doesn't want to coordinate ten separate suppliers — it wants one party accountable for the entire day's success.</p>
</blockquote>

<h2>The Right Planning Timeline for a National Festival or Kashta Event</h2>

<p>An event at national-festival scale needs lead time that's completely different from an indoor event. Site design and approvals typically start 8 to 12 weeks out, followed by sub-supplier contracting (tents, sound and lighting, entertainment) 6 to 8 weeks out, then physical on-site build-out usually in the final week before the event, with a day or two of buffer for a full rehearsal before guests arrive. Delays at any stage show up directly in execution quality — particularly for an element like royal tents, which need adequate time for interior fit-out after the structure is raised.</p>

<h2>What Drives the Cost of a National Festival</h2>

<p>Budget varies significantly by site size, number of event days, tent size and count, the level of sound and lighting production (especially evening laser lighting), and the number of folkloric performances and entertainment segments. Events that contract a single production company for all of these elements typically get more efficient pricing than contracting each supplier separately, since coordinating between elements becomes an internal responsibility rather than an added cost line the client carries.</p>

<h2>Why Window Is a Top Choice for Festivals and Events in Saudi Arabia</h2>

<p>Over 25 years of experience producing events at every scale, from closed-door conferences to open national festivals. The ability to manage full production — design, execution, on-site operation — under one team reduces the coordination risk of working across multiple vendors, and gives the client a single point of contact responsible for the entire guest experience from gate to exit.</p>

<h2>Practical Tips Before Hiring a Festival Production Company</h2>

<ul>
<li><strong>Ask for real examples of open-air events</strong> of similar scale, not just indoor venue work — the operational difference is significant.</li>
<li><strong>Discuss a weather contingency plan early</strong> (wind, heat, rare rain) — open-air events in Riyadh always need a backup plan.</li>
<li><strong>Designate one accountable point of contact</strong> for day-to-day coordination rather than dealing directly with every sub-supplier.</li>
<li><strong>Review the performance schedule</strong> to make sure folkloric segments don't conflict with peak times in other zones of the festival.</li>
</ul>

<h2>Frequently Asked Questions About National Festival & Kashta Event Organization</h2>

<h3>What was the Kashta Festival and who organized it?</h3>
<p>The Kashta Festival was a national event organized for Riyadh Municipality in Rimah Governorate, with Window Advertising Agency handling full production from design through on-site operation.</p>

<h3>What did Window Advertising Agency provide for the Kashta Festival?</h3>
<p>Design, site planning, infrastructure, entertainment, traditional hospitality, and technical sound and lighting production, including custom gates and signage and evening laser lighting.</p>

<h3>What entertainment activities were included in the festival?</h3>
<p>Saudi folkloric performances, falconry photo stations, a children's puppet theater, drawing competitions, and interactive costumed characters.</p>

<h3>How does Window handle the technical side of major national events?</h3>
<p>With professional sound and lighting production for the main stage, including evening laser lighting and furnishing that supports a unified visual identity across the whole site.</p>

<h3>What types of events does Window Advertising Agency organize?</h3>
<p>From closed conferences and exhibitions to open national festivals and Kashta events, with full management under one production team.</p>

<h3>When should planning start for a national festival or Kashta event?</h3>
<p>Ideally 8 to 12 weeks before the target date at minimum, especially if the event includes royal tents or major sound and lighting production, to allow enough time for approvals, on-site build-out, and a full rehearsal.</p>

<h2>Related Articles</h2>

<ul>
<li><a href="https://windowadv.com/en/blogs/event-backdrop-design-guide-riyadh">Event Backdrop Printing Company in Riyadh</a></li>
<li><a href="https://windowadv.com/en/blogs/advertising-display-stands-riyadh">Best Advertising Display Stands in Riyadh & Saudi Arabia</a></li>
<li><a href="https://windowadv.com/en/blogs/company-profile-design-riyadh">Professional Company Profile Design in Riyadh</a></li>
</ul>

<p><a href="https://windowadv.com/en/contact">Contact us for a quote</a></p>
HTML;
    }
};
