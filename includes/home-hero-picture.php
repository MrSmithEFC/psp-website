<?php
/* Home page hero picture (approved 17 Dec 2026, mock https://claude.ai/artifact/C4WtJET1bSs9FC4uQo28ow):
   a made-up sample website "Hartley & Rose" with its matching mini dashboard in front. Pure HTML/CSS,
   sizes in em inside a container query, so it scales with the column. Styles: .psp-hh__pic in site.css. */
?>
<figure class="psp-hh__pic" role="img" aria-label="An example interior design website in deep teal, blush and champagne, with its matching business dashboard in front showing bookings, takings, enquiries, a weekly chart, a pie chart of work and today's appointments">
   <div class="stage">
    <div class="site">
      <div class="bar"><i></i><i></i><i></i><span>hartleyandrose.co.uk</span></div>
      <div class="snav"><b>Hartley <em>&amp;</em> Rose</b><span><span>Projects</span><span>Services</span><span>Journal</span><span>Contact</span></span></div>
      <div class="shero">
        <div class="stext"><small>Interior design studio</small><p class="h2">Rooms that feel like <em>home</em></p><p>Thoughtful interiors for homes and boutique spaces.</p><span class="sbtn">Book a design visit</span></div>
        <div class="room"><svg viewBox="0 0 300 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
          <defs><linearGradient id="hh-w" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F3E3CF"/><stop offset="1" stop-color="#E7CDB3"/></linearGradient>
          <linearGradient id="hh-win" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFF6E6"/><stop offset="1" stop-color="#F2D8B6"/></linearGradient>
          <linearGradient id="hh-so" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2F7F8C"/><stop offset="1" stop-color="#16414D"/></linearGradient></defs>
          <rect width="300" height="220" fill="url(#hh-w)"/>
          <rect x="150" y="22" width="110" height="112" rx="55" fill="url(#hh-win)" stroke="#D8B58C" stroke-width="3"/>
          <path d="M205 22v112M150 80h110" stroke="#D8B58C" stroke-width="2"/>
          <rect y="168" width="300" height="52" fill="#C9A27C"/>
          <ellipse cx="140" cy="200" rx="120" ry="14" fill="#B8876A" opacity=".55"/>
          <path d="M40 120q0-14 14-14h132q14 0 14 14v24H40z" fill="url(#hh-so)"/>
          <rect x="28" y="138" width="184" height="34" rx="12" fill="#1E5560"/>
          <rect x="44" y="132" width="72" height="20" rx="8" fill="#2F7F8C"/><rect x="122" y="132" width="72" height="20" rx="8" fill="#2F7F8C"/>
          <rect x="60" y="112" width="26" height="22" rx="6" fill="#F0B79E" transform="rotate(-8 73 123)"/>
          <rect x="150" y="112" width="26" height="22" rx="6" fill="#EFD9A8" transform="rotate(7 163 123)"/>
          <path d="M40 172v12M200 172v12" stroke="#7A5638" stroke-width="5"/>
          <path d="M262 60v108" stroke="#B98B4E" stroke-width="3"/><path d="M246 60h32l-8-22h-16z" fill="#EFD9A8"/>
          <ellipse cx="262" cy="170" rx="14" ry="4" fill="#B98B4E"/>
          <path d="M22 168c-4-30 8-48 4-70M22 120c-12-6-18-2-22 4M24 108c10-8 18-6 22 0M20 140c-12 0-16 6-16 10M24 132c12-4 18 0 20 6" stroke="#2E6B5E" stroke-width="5" fill="none" stroke-linecap="round"/>
          <path d="M8 168h30l-4 24h-22z" fill="#C46A4E"/>
        </svg></div>
      </div>
      <div class="srow"><div><span>Living rooms</span></div><div><span>Kitchens</span></div><div><span>Boutique hotels</span></div></div>
    </div>

    <div class="dash">
      <div class="side"><i></i><i class="on"></i><i></i><i></i><i></i><i></i></div>
      <div class="main">
        <div class="top"><b>Good morning, Ella</b><span><?= date("l j F") ?></span></div>
        <div class="kpis">
          <div class="k" style="--c:#16414D"><small>Visits today</small><b>6</b><em>2 new clients</em></div>
          <div class="k" style="--c:#C46A4E"><small>Takings this month</small><b>£14,860</b><em>▲ 18%</em></div>
          <div class="k" style="--c:#B98B4E"><small>New enquiries</small><b>9</b><em>▲ 3 this week</em></div>
          <div class="k" style="--c:#2F7F8C"><small>Deposits held</small><b>£3,200</b><em>4 projects</em></div>
        </div>
        <div class="row2">
          <div class="card"><p class="h4">Takings by week <span>last 8 weeks</span></p>
            <div class="bars"><div><i style="height:42%"></i><span>W1</span></div><div><i style="height:55%"></i><span>W2</span></div><div><i style="height:48%"></i><span>W3</span></div><div><i style="height:66%"></i><span>W4</span></div><div><i style="height:92%"></i><span>W5</span></div><div><i style="height:71%"></i><span>W6</span></div><div><i style="height:78%"></i><span>W7</span></div><div><i style="height:86%"></i><span>W8</span></div></div></div>
          <div class="card"><p class="h4">Work by type</p>
            <div class="donut"><svg viewBox="0 0 42 42" aria-hidden="true"><circle cx="21" cy="21" r="15.9" fill="none" stroke="#16414D" stroke-width="7" stroke-dasharray="45 55" transform="rotate(-90 21 21)"/><circle cx="21" cy="21" r="15.9" fill="none" stroke="#E8A487" stroke-width="7" stroke-dasharray="28 72" stroke-dashoffset="-45" transform="rotate(-90 21 21)"/><circle cx="21" cy="21" r="15.9" fill="none" stroke="#D9B26E" stroke-width="7" stroke-dasharray="17 83" stroke-dashoffset="-73" transform="rotate(-90 21 21)"/><circle cx="21" cy="21" r="15.9" fill="none" stroke="#7FA8A9" stroke-width="7" stroke-dasharray="10 90" stroke-dashoffset="-90" transform="rotate(-90 21 21)"/></svg>
            <ul><li style="--c:#16414D">Full rooms 45%</li><li style="--c:#E8A487">Consults 28%</li><li style="--c:#D9B26E">Styling 17%</li><li style="--c:#7FA8A9">Shop 10%</li></ul></div></div>
        </div>
        <div class="card list"><p class="h4">Today <span>3 of 6</span></p>
          <div class="r"><b>10:00</b><span>Design visit · Mrs Hart, York</span><span class="tagp" style="--c:#F7DCCF">Deposit paid</span></div>
          <div class="r"><b>12:30</b><span>Fabric samples · The Old Mill Hotel</span><span class="tagp" style="--c:#DCE9E8">Confirmed</span></div>
          <div class="r"><b>15:00</b><span>Kitchen plan sign-off · J. Patel</span><span class="tagp" style="--c:#F4E6C8">Stage 2 due</span></div>
        </div>
      </div>
    </div>
   </div>
    <p class="cap"><b>Everything matches</b>Keep your own favourite colours, or pick from our example looks. Your website and dashboard match either way.</p>
  </figure>
