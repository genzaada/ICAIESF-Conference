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
        $isGuests = ($tierTitle === 'Guests of Honour');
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
            $tierId = 'guests-of-honour';
            $tierBadge = 'Distinguished Dignitaries';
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
                $imgUrl = $hasImage ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : '';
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
                  <div class="member-photo-frame <?= !$hasImage ? 'member-placeholder-frame' : '' ?>">
                    <?php if ($hasImage): ?>
                      <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                    <?php else: ?>
                      <div class="academic-monogram-circle" aria-hidden="true">
                        <span><?= e(get_member_initials($m['name'])) ?></span>
                      </div>
                    <?php endif; ?>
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
                $imgUrl = $hasImage ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : '';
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
                  <div class="member-photo-frame <?= !$hasImage ? 'member-placeholder-frame' : '' ?>">
                    <?php if ($hasImage): ?>
                      <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                    <?php else: ?>
                      <div class="academic-monogram-circle" aria-hidden="true">
                        <span><?= e(get_member_initials($m['name'])) ?></span>
                      </div>
                    <?php endif; ?>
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
            <!-- 3. Guests of Honour Grid (Preserved exactly as existing) -->
            <div class="guests-of-honour-grid">
              <?php foreach ($members as $m):
                $hasPhoto = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : '';
              ?>
                <div class="guest-card">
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

                  <div style="display: flex; flex-direction: column; align-items: center; width: 100%; flex-grow: 1;">
                    <div class="guest-avatar">
                      <?php if ($hasPhoto): ?>
                        <img src="<?= e($imgUrl) ?>" alt="<?= e($m['name']) ?>" loading="lazy" width="88" height="88">
                      <?php else: ?>
                        <div class="guest-monogram" title="<?= e($m['name']) ?>">
                          <?= e(get_member_initials($m['name'])) ?>
                        </div>
                      <?php endif; ?>
                    </div>

                    <h4 class="guest-name"><?= e($m['name']) ?></h4>
                    <p class="guest-role"><?= e($m['designation'] ?? $m['role']) ?></p>
                    <p class="guest-org"><?= e($m['organization'] ?? $m['org']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php elseif ($isTechnical): ?>
            <!-- 4. Technical Committee (Collapsible Accordion / Grid View) -->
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
                <span class="tech-trigger-chevron" id="techTriggerChevron" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                  </svg>
                </span>
              </button>
              <div id="techCommitteeContent"
                   class="tech-committee-panel"
                   role="region"
                   aria-labelledby="techCommitteeTrigger"
                   hidden>
                <div class="tech-committee-grid">
                  <?php foreach ($members as $idx => $name): ?>
                    <div class="tech-member-item">
                      <span class="tech-member-bullet" aria-hidden="true"></span>
                      <span class="tech-member-name"><?= e($name) ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

          <?php elseif ($isOrganising): ?>
            <!-- 5. Organising Committee Grid (Individual Leadership Cards) -->
            <div class="organising-grid">
              <?php foreach ($members as $m):
                $isConvener = !empty($m['is_convener']);
                $isCoConvener = !empty($m['is_coconvener']);
                $cardExtraClass = $isConvener ? 'convener-card' : ($isCoConvener ? 'coconvener-card' : '');
                $hasPhoto = !empty($m['image']) && file_exists(__DIR__ . '/../../' . $m['image']);
                $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : '';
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
                  <div class="member-photo-frame <?= !$hasPhoto ? 'member-placeholder-frame' : '' ?>">
                    <?php if ($hasPhoto): ?>
                      <img src="<?= e($imgUrl) ?>" alt="Portrait of <?= e($m['name']) ?>" class="member-photo" loading="lazy">
                    <?php else: ?>
                      <div class="academic-monogram-circle" aria-hidden="true">
                        <span><?= e(get_member_initials($m['name'])) ?></span>
                      </div>
                    <?php endif; ?>
                  </div>

                  <!-- Member Info Block -->
                  <div class="member-info">
                    <?php if ($isConvener): ?>
                      <div style="margin-bottom: 0.35rem;">
                        <span class="convener-pill">Convener</span>
                      </div>
                    <?php elseif ($isCoConvener): ?>
                      <div style="margin-bottom: 0.35rem;">
                        <span class="coconvener-pill">Co-Convener</span>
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
                $imgUrl = $hasPhoto ? asset_url(implode('/', array_map('rawurlencode', explode('/', $m['image'])))) : '';
                $designation = !empty($m['role']) ? $m['role'] : (!empty($m['designation']) ? $m['designation'] : '');
                $org = !empty($m['org']) ? $m['org'] : (!empty($m['organization']) ? $m['organization'] : '');
              ?>
                <div class="member-card committee-card advisory-card">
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

                  <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 0.75rem;">
                    <?php if ($hasPhoto): ?>
                      <div class="committee-avatar-photo-wrap">
                        <img src="<?= e($imgUrl) ?>" alt="Photo of <?= e($m['name']) ?>" class="committee-avatar-photo" loading="lazy">
                      </div>
                    <?php else: ?>
                      <div class="committee-avatar-monogram" aria-hidden="true" title="<?= e($m['name']) ?>">
                        <span><?= e(get_member_initials($m['name'])) ?></span>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="member-info">
                    <h4 class="member-name"><?= e($m['name']) ?></h4>
                    <?php if (!empty($designation)): ?>
                      <span class="font-mono text-xs uppercase font-bold" style="font-size: 9px; padding: 0.2rem 0.55rem; border-radius: 9999px; background: rgba(18, 124, 111, 0.08); color: var(--color-primary-700); display: inline-block;">
                        <?= e($designation) ?>
                      </span>
                    <?php elseif (!empty($org)): ?>
                      <span class="font-mono text-xs uppercase font-bold" style="font-size: 9px; padding: 0.2rem 0.55rem; border-radius: 9999px; background: rgba(18, 124, 111, 0.08); color: var(--color-primary-700); display: inline-block;">
                        <?= e($org) ?>
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
