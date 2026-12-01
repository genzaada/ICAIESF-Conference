<?php
/**
 * Conference Leadership & Committees Directory Section
 * Hierarchical presentation of verified conference leadership, guests of honour, technical, organizing, and advisory bodies.
 * 
 * Order of Sections:
 * 1. Patrons
 * 2. Conference Leadership
 * 3. Guests of Honour
 * 4. Technical Committee
 * 5. Organising Committee
 * 6. Advisory Committee
 */
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';
$committee = $conferenceData['committee'];
?>
<section id="committee" class="section-light sankalp-committee" style="padding-top: 6rem; padding-bottom: 6rem; scroll-margin-top: 5rem;">
  <div class="container">

    <!-- Section Main Heading -->
    <div class="reveal-up text-center" style="text-align: center; margin-bottom: 3.5rem;">
      <h2 class="font-display font-bold tracking-tight text-3xl md:text-4xl" style="font-size: clamp(1.75rem, 3vw, 2.25rem); color: var(--color-text-heading); margin-bottom: 0.75rem;">
        Conference Leadership &amp; Committees
      </h2>
      <div style="margin: 0.5rem auto 0 auto; width: 3.5rem; height: 4px; border-radius: 9999px; background: var(--color-primary-500);"></div>
    </div>

    <!-- Committee Tiers Container -->
    <div style="display: flex; flex-direction: column; gap: 3.5rem;">
      <?php foreach ($committee as $tierTitle => $members):
        $isPatrons = ($tierTitle === 'Patrons');
        $isConferenceLeadership = ($tierTitle === 'Conference Leadership');
        $isGuests = ($tierTitle === 'Guests of Honour' || $tierTitle === 'Distinguished Speakers');
        $isTechnical = ($tierTitle === 'Technical Committee');
        $isOrganising = ($tierTitle === 'Organising Committee');
        $isAdvisory = ($tierTitle === 'Advisory Committee');

        // Assign tier anchor id
        if ($isPatrons) {
            $tierId = 'patrons';
            $tierBadge = 'Eminent Patrons';
        } elseif ($isConferenceLeadership) {
            $tierId = 'conference-leadership';
            $tierBadge = 'Distinguished Leaders';
        } elseif ($isGuests) {
            $tierId = 'distinguished-speakers';
            $tierBadge = 'Distinguished Speakers';
        } elseif ($isTechnical) {
            $tierId = 'technical-committee';
            $tierBadge = 'Distinguished Members';
        } elseif ($isOrganising) {
            $tierId = 'organising-committee';
            $tierBadge = 'Distinguished Members';
        } else {
            $tierId = 'advisory-committee';
            $tierBadge = 'Distinguished Members';
        }
      ?>
        <div id="<?= e($tierId) ?>" class="reveal-up" style="scroll-margin-top: 6rem;">
          <!-- Tier Header -->
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.875rem;">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
              <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: var(--color-accent-amber);"></span>
              <h3 class="font-mono uppercase tracking-wider font-bold" style="font-size: 0.875rem; color: var(--color-primary-800); margin: 0;">
                <?= e($tierTitle) ?>
              </h3>
            </div>
            <span class="font-mono text-xs" style="font-size: 10px; color: var(--color-text-body); font-weight: 600;">
              <?= count($members) ?> <?= e($tierBadge) ?>
            </span>
          </div>

          <?php if ($isPatrons): ?>
            <!-- 1. Patrons Grid (3 Columns on Desktop) -->
            <div class="patrons-grid">
              <?php foreach ($members as $m):
                $hasImage = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $defaultPhoto = asset_url('assets/images/speakers/default%20user%20profile%20icon.jpg');
                $imgUrl = $hasImage ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : $defaultPhoto;
              ?>
                <div class="member-card leadership-card patron-card">
                  <?php if (!empty($m['linkedin'])): ?>
                    <a href="<?= e($m['linkedin']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="card-top-linkedin-btn"
                       aria-label="<?= e($m['name']) ?> on LinkedIn"
                       title="View <?= e($m['name']) ?> on LinkedIn">
                      <?= render_icon('linkedin') ?>
                    </a>
                  <?php endif; ?>

                  <!-- Portrait Stage -->
                  <div class="member-photo-frame">
                    <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                  </div>

                  <!-- Member Info Block -->
                  <div class="member-info">
                    <?php if (!empty($m['role'])): ?>
                      <p class="member-role"><?= e($m['role']) ?></p>
                    <?php endif; ?>
                    <h4 class="member-name"><?= e($m['name']) ?></h4>
                    <?php if (!empty($m['org'])): ?>
                      <p class="member-org"><?= e($m['org']) ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php elseif ($isConferenceLeadership): ?>
            <!-- 2. Conference Leadership Grid (4 Columns on Desktop) -->
            <div class="conference-leadership-grid">
              <?php foreach ($members as $m):
                $hasImage = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $defaultPhoto = asset_url('assets/images/speakers/default%20user%20profile%20icon.jpg');
                $imgUrl = $hasImage ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : $defaultPhoto;
              ?>
                <div class="member-card leadership-card conf-lead-card">
                  <?php if (!empty($m['linkedin'])): ?>
                    <a href="<?= e($m['linkedin']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="card-top-linkedin-btn"
                       aria-label="<?= e($m['name']) ?> on LinkedIn"
                       title="View <?= e($m['name']) ?> on LinkedIn">
                      <?= render_icon('linkedin') ?>
                    </a>
                  <?php endif; ?>

                  <!-- Portrait Stage -->
                  <div class="member-photo-frame">
                    <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                  </div>

                  <!-- Member Info Block -->
                  <div class="member-info">
                    <?php if (!empty($m['role'])): ?>
                      <p class="member-role"><?= e($m['role']) ?></p>
                    <?php endif; ?>
                    <h4 class="member-name"><?= e($m['name']) ?></h4>
                    <?php if (!empty($m['org'])): ?>
                      <p class="member-org"><?= e($m['org']) ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php elseif ($isGuests): ?>
            <!-- 3. Distinguished Speakers Grid -->
            <div class="guests-of-honour-grid distinguished-speakers-grid">
              <?php foreach ($members as $m):
                $hasPhoto = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $defaultPhoto = asset_url('assets/images/speakers/default%20user%20profile%20icon.jpg');
                $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : $defaultPhoto;
              ?>
                <div class="member-card leadership-card guest-card distinguished-speaker-card">
                  <?php if (!empty($m['linkedin'])): ?>
                    <a href="<?= e($m['linkedin']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="card-top-linkedin-btn"
                       aria-label="<?= e($m['name']) ?> on LinkedIn"
                       title="View <?= e($m['name']) ?> on LinkedIn">
                      <?= render_icon('linkedin') ?>
                    </a>
                  <?php endif; ?>

                  <!-- Portrait Stage -->
                  <div class="member-photo-frame">
                    <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                  </div>

                  <!-- Member Info Block -->
                  <div class="member-info">
                    <h4 class="member-name"><?= e($m['name']) ?></h4>
                    <p class="member-role"><?= e($m['designation'] ?? $m['role']) ?></p>
                    <p class="member-org"><?= e($m['organization'] ?? $m['org']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php elseif ($isTechnical): ?>
            <!-- 4. Technical Committee (Collapsible Accordion / Dropdown Directory) -->
            <div class="tech-committee-accordion">
              <button type="button"
                      class="tech-committee-trigger"
                      id="techCommitteeTrigger"
                      aria-expanded="false"
                      aria-controls="techCommitteeContent"
                      onclick="toggleTechCommittee()">
                <span class="tech-trigger-left">
                  <span class="tech-trigger-icon" aria-hidden="true"><?= render_icon('users') ?></span>
                  <span class="tech-trigger-text">
                    <span class="tech-trigger-label" id="techTriggerLabel">View Committee Members</span>
                  </span>
                </span>
                <span class="tech-trigger-right">
                  <span class="tech-trigger-badge"><?= count($members) ?> Experts</span>
                  <span class="tech-trigger-chevron" id="techTriggerChevron" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                  </span>
                </span>
              </button>
              <div id="techCommitteeContent"
                   class="tech-committee-panel"
                   role="region"
                   aria-labelledby="techCommitteeTrigger"
                   hidden>
                <div class="tech-panel-header">
                  <p class="tech-panel-description">
                    <svg class="tech-panel-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    Distinguished faculty, principal researchers, and domain specialists reviewing technical tracks and papers for ICAIESF 2027.
                  </p>
                </div>
                <div class="tech-committee-grid">
                  <?php foreach ($members as $idx => $m):
                    $name = is_array($m) ? ($m['name'] ?? '') : $m;
                    $designation = is_array($m) ? ($m['designation'] ?? $m['role'] ?? '') : '';
                    $org = is_array($m) ? ($m['organization'] ?? $m['org'] ?? '') : '';
                  ?>
                    <div class="tech-member-card">
                      <div class="tech-card-top">
                        <h4 class="tech-card-name"><?= e($name) ?></h4>
                      </div>
                      <?php if (!empty($designation)): ?>
                        <p class="tech-card-role"><?= e($designation) ?></p>
                      <?php endif; ?>
                      <?php if (!empty($org) && $org !== '—'): ?>
                        <p class="tech-card-org"><?= e($org) ?></p>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

          <?php elseif ($isOrganising): ?>
            <!-- 5. Organising Committee Grid (Individual Leadership Cards: 4 above, 3 below) -->
            <div class="organising-grid">
              <?php foreach ($members as $m):
                $badge = $m['badge'] ?? (!empty($m['is_convener']) ? 'Convener' : (!empty($m['is_coconvener']) ? 'Co-Convener' : null));
                $badgeClass = $m['badge_class'] ?? ($badge === 'Conference Chair' || $badge === 'Convener' ? 'chair-pill' : ($badge === 'Administrative Coordinator' ? 'coordinator-pill' : 'cochair-pill'));
                $cardExtraClass = ($badge === 'Conference Chair' || !empty($m['is_convener'])) ? 'chair-card' : (!empty($badge) ? 'cochair-card' : '');
                $hasPhoto = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $defaultPhoto = asset_url('assets/images/speakers/default%20user%20profile%20icon.jpg');
                $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : $defaultPhoto;
              ?>
                <div class="member-card leadership-card organising-leadership-card <?= $cardExtraClass ?>">
                  <?php if (!empty($m['linkedin'])): ?>
                    <a href="<?= e($m['linkedin']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="card-top-linkedin-btn"
                       aria-label="<?= e($m['name']) ?> on LinkedIn"
                       title="View <?= e($m['name']) ?> on LinkedIn">
                      <?= render_icon('linkedin') ?>
                    </a>
                  <?php endif; ?>

                  <!-- Portrait Stage -->
                  <div class="member-photo-frame">
                    <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                  </div>

                  <!-- Member Info Block -->
                  <div class="member-info">
                    <?php if (!empty($badge)): ?>
                      <div style="margin-bottom: 0.35rem;">
                        <span class="<?= e($badgeClass) ?>"><?= e($badge) ?></span>
                      </div>
                    <?php endif; ?>

                    <?php if (!empty($m['role'])): ?>
                      <div style="margin-bottom: 0.35rem;">
                        <span class="font-mono text-xs uppercase font-bold" style="font-size: 9px; padding: 0.2rem 0.55rem; border-radius: 9999px; background: rgba(18, 124, 111, 0.08); color: var(--color-primary-700); display: inline-block;">
                          <?= e($m['role']) ?>
                        </span>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($m['secondary_role'])): ?>
                      <div style="margin-bottom: 0.35rem;">
                        <span class="font-mono text-xs uppercase font-bold" style="font-size: 9px; padding: 0.2rem 0.55rem; border-radius: 9999px; background: rgba(18, 124, 111, 0.16); color: var(--color-primary-800); border: 1px solid rgba(18, 124, 111, 0.25); display: inline-block;">
                          <?= e($m['secondary_role']) ?>
                        </span>
                      </div>
                    <?php endif; ?>

                    <h4 class="member-name"><?= e($m['name']) ?></h4>
                    <?php if (!empty($m['org'])): ?>
                      <p class="member-org"><?= e($m['org']) ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php else: ?>
            <!-- 6. Advisory Committee Grid -->
            <div class="committee-three-grid">
              <?php foreach ($members as $m):
                $hasPhoto = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $defaultPhoto = asset_url('assets/images/speakers/default%20user%20profile%20icon.jpg');
                $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : $defaultPhoto;
                $designation = !empty($m['role']) ? $m['role'] : (!empty($m['designation']) ? $m['designation'] : '');
                $org = !empty($m['org']) ? $m['org'] : (!empty($m['organization']) ? $m['organization'] : '');
              ?>
                <div class="member-card leadership-card advisory-card">
                  <?php if (!empty($m['linkedin'])): ?>
                    <a href="<?= e($m['linkedin']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="card-top-linkedin-btn"
                       aria-label="<?= e($m['name']) ?> on LinkedIn"
                       title="View <?= e($m['name']) ?> on LinkedIn">
                      <?= render_icon('linkedin') ?>
                    </a>
                  <?php endif; ?>

                  <!-- Portrait Stage -->
                  <div class="member-photo-frame">
                    <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                  </div>

                  <!-- Member Info Block -->
                  <div class="member-info">
                    <h4 class="member-name"><?= e($m['name']) ?></h4>
                    <p class="member-role"><?= !empty($designation) ? e($designation) : '&nbsp;' ?></p>
                    <p class="member-org"><?= !empty($org) ? e($org) : '&nbsp;' ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php endif; ?>
        </div>

        <?php if ($isGuests && !empty($conferenceData['speakers'])):
          $speakers = $conferenceData['speakers'];
        ?>
          <!-- 4. Keynote Speakers (Positioned after Distinguished Speakers) -->
          <div id="speakers" class="reveal-up sankalp-speakers" style="scroll-margin-top: 6rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.875rem;">
              <div style="display: flex; align-items: center; gap: 0.625rem;">
                <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: var(--color-accent-amber);"></span>
                <h3 class="font-mono uppercase tracking-wider font-bold" style="font-size: 0.875rem; color: var(--color-primary-800); margin: 0;">
                  Keynote Speakers
                </h3>
              </div>
              <span class="font-mono text-xs" style="font-size: 10px; color: var(--color-text-body); font-weight: 600;">
                <?= count($speakers) ?> Distinguished Speakers
              </span>
            </div>

            <div class="speakers-desktop-grid">
              <?php foreach ($speakers as $speaker): ?>
                <?php
                  $hasPhoto = !empty($speaker['image']) && file_exists(__DIR__ . '/../../' . $speaker['image']);
                  $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $speaker['image'])))) : '';
                ?>
                <div class="speaker-card">
                  <?php if (!empty($speaker['linkedin'])): ?>
                    <a href="<?= e($speaker['linkedin']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="card-top-linkedin-btn"
                       aria-label="<?= e($speaker['name']) ?> on LinkedIn"
                       title="View <?= e($speaker['name']) ?> on LinkedIn">
                      <?= render_icon('linkedin') ?>
                    </a>
                  <?php endif; ?>

                  <div style="display: flex; flex-direction: column; align-items: center; width: 100%; flex-grow: 1;">
                    <div class="speaker-avatar">
                      <?php if ($hasPhoto): ?>
                        <img src="<?= e($imgUrl) ?>" alt="<?= e($speaker['name']) ?>" loading="lazy" width="88" height="88">
                      <?php else: ?>
                        <div class="speaker-monogram" title="<?= e($speaker['name']) ?>">
                          <?= e(get_member_initials($speaker['name'])) ?>
                        </div>
                      <?php endif; ?>
                    </div>

                    <h3 class="speaker-name"><?= e($speaker['name']) ?></h3>
                    <p class="speaker-role"><?= e($speaker['designation']) ?></p>
                    <p class="speaker-org"><?= e($speaker['organization']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

  </div>
</section>
