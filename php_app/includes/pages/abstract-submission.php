<?php
/**
 * Paper Submission Page View Template
 * ICAIESF 2027 — Paper Submission Guidelines & Author Instructions
 */
$config = $config ?? require __DIR__ . '/../../config/app.php';
$conferenceData = $conferenceData ?? require __DIR__ . '/../../config/conference_data.php';

$paperDeadline = 'January 15, 2027';
if (!empty($conferenceData['dates'])) {
    foreach ($conferenceData['dates'] as $d) {
        if ($d['label'] === 'Paper Submission Deadline') {
            $paperDeadline = $d['date'];
            break;
        }
    }
}
?>
<main id="main-content" tabindex="-1" class="page-view" style="<?= in_array(($currentPage ?? 'home'), ['abstract-submission', 'paper-submission'], true) ? 'display:block;' : 'display:none;' ?> min-height: 80vh; outline:none; scroll-margin-top: 5.5rem;">

  <?php require __DIR__ . '/../sections/hero.php'; ?>

  <!-- Important Dates Landscape Section -->
  <section id="important-dates-schedule" class="section-light" style="padding-top: 3rem; padding-bottom: 0.5rem; scroll-margin-top: 5rem;">
    <div class="container">
      <div class="reveal-up">
        
        <!-- Header with Pill -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.75rem;">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 4px; height: 1.5rem; border-radius: 9999px; background: var(--color-primary-700);"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0; letter-spacing: 0.02em;">
              Important Dates
            </h2>
          </div>
          <span class="font-mono uppercase font-bold" style="font-size: 10px; color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.35rem 0.85rem; border-radius: 9999px; letter-spacing: 0.05em;">
            Official Schedule
          </span>
        </div>

        <!-- Landscape Dates Table Card -->
        <div class="card" style="padding: 1.5rem; background: #ffffff; border: 1px solid var(--color-border); border-radius: 1rem; box-shadow: 0 4px 16px rgba(0,0,0,0.03); overflow: hidden;">
          
          <!-- Desktop / Tablet Horizontal Table -->
          <div class="hidden sm:block" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
              <thead>
                <tr style="border-bottom: 2px solid var(--color-border); text-align: left;">
                  <th scope="col" style="padding: 0.875rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--color-primary-700); font-family: var(--font-mono);">
                    Conference Milestone
                  </th>
                  <th scope="col" style="padding: 0.875rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--color-primary-700); font-family: var(--font-mono); width: 220px; text-align: right;">
                    Official Date
                  </th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($conferenceData['dates'])): ?>
                  <?php foreach ($conferenceData['dates'] as $idx => $d): ?>
                    <?php
                    $isDeadline = ($d['type'] ?? '') === 'deadline';
                    $isEvent = ($d['type'] ?? '') === 'event';
                    $rowBg = $isDeadline 
                      ? 'background: #fff1f2;' 
                      : ($isEvent ? 'background: rgba(18,124,111,0.05);' : ($idx % 2 === 1 ? 'background: var(--color-bg-light);' : 'background: #ffffff;'));
                    $titleColor = $isDeadline ? '#be123c;' : '#111827;';
                    ?>
                    <tr style="<?= $rowBg ?> border-bottom: 1px solid var(--color-border); transition: background 0.15s;">
                      <td style="padding: 1rem; border-top: 1px solid var(--color-border);">
                        <div style="display: flex; align-items: center; gap: 0.625rem;">
                          <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: <?= $isDeadline ? '#be123c' : ($isEvent ? 'var(--color-primary-700)' : 'var(--color-accent-amber)') ?>;"></span>
                          <span style="font-size: 0.9375rem; font-weight: 700; color: <?= $titleColor ?>">
                            <?= e($d['label']) ?>
                          </span>
                        </div>
                      </td>
                      <td style="padding: 1rem; text-align: right; border-top: 1px solid var(--color-border); white-space: nowrap;">
                        <span class="font-mono font-bold" style="font-size: 0.9375rem; color: var(--color-primary-700); background: #ffffff; border: 1px solid var(--color-border); padding: 0.35rem 0.75rem; border-radius: 0.5rem; display: inline-block;">
                          <?= e($d['date']) ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <!-- Mobile Cards Layout (Stacked gracefully on narrow viewports) -->
          <div class="sm:hidden" style="display: flex; flex-direction: column; gap: 0.75rem;">
            <?php if (!empty($conferenceData['dates'])): ?>
              <?php foreach ($conferenceData['dates'] as $d): ?>
                <?php
                $isDeadline = ($d['type'] ?? '') === 'deadline';
                $isEvent = ($d['type'] ?? '') === 'event';
                $cardBg = $isDeadline ? 'background: #fff1f2; border: 1px solid #ffe4e6;' : ($isEvent ? 'background: rgba(18,124,111,0.06); border: 1px solid #ccfbf1;' : 'border: 1px solid var(--color-border); background: var(--color-bg-light);');
                ?>
                <div style="padding: 1rem; border-radius: 0.75rem; <?= $cardBg ?> display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem 0.75rem;">
                  <span style="font-size: 0.875rem; font-weight: 700; color: <?= $isDeadline ? '#be123c' : '#111827' ?>;">
                    <?= e($d['label']) ?>
                  </span>
                  <span class="font-mono font-bold" style="font-size: 0.875rem; color: var(--color-primary-700); background: #ffffff; border: 1px solid var(--color-border); padding: 0.25rem 0.625rem; border-radius: 0.5rem; flex-shrink: 0; white-space: nowrap;">
                    <?= e($d['date']) ?>
                  </span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- Footnote notice -->
          <div style="margin-top: 1.25rem; padding-top: 0.875rem; border-top: 1px solid var(--color-border); display: flex; align-items: center; justify-content: flex-start;">
            <p style="font-size: 11px; color: var(--color-text-body); margin: 0; line-height: 1.4;">
              * All deadlines are 23:59 IST (Indian Standard Time, UTC+5:30). Authors are advised to complete submissions in advance.
            </p>
          </div>

        </div>

      </div>
    </div>
  </section>

  <?php require __DIR__ . '/../sections/cfp-fees.php'; ?>

  <!-- Registration Information & Accommodation -->
  <section class="section-white" style="padding-top: 3rem; padding-bottom: 3rem;">
    <div class="container">
      <div class="reveal-up" style="text-align: left;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
          <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
          <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
            Registration Information
          </h2>
        </div>

        <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; display: flex; flex-direction: column; gap: 0.875rem;">
          <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <span style="width: 1.375rem; height: 1.375rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.2rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700);">
              <?= render_icon('check') ?>
            </span>
            <span style="font-size: 1rem; line-height: 1.65; color: #111827;">
              Registration fees for delegates from SAARC countries include the registration kit and food. Accommodation options can be shared upon request.
            </span>
          </li>
          <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <span style="width: 1.375rem; height: 1.375rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.2rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700);">
              <?= render_icon('check') ?>
            </span>
            <span style="font-size: 1rem; line-height: 1.65; color: #111827;">
              Registration fees for delegates from non-SAARC countries include the registration kit, food, and accommodation.
            </span>
          </li>
          <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <span style="width: 1.375rem; height: 1.375rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.2rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700);">
              <?= render_icon('check') ?>
            </span>
            <span style="font-size: 1rem; line-height: 1.65; color: #111827;">
              Presenting authors must register and pay the applicable fees as communicated by the conference organizers, within the prescribed deadline.
            </span>
          </li>
          <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <span style="width: 1.375rem; height: 1.375rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.2rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700);">
              <?= render_icon('check') ?>
            </span>
            <span style="font-size: 1rem; line-height: 1.65; color: #111827;">
              All co-authors attending the conference in person must individually register and pay the applicable registration fee.
            </span>
          </li>
        </ul>

        <div style="padding-top: 0.25rem;">
          <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">
            Accommodation
          </h3>
          <p style="font-size: 1rem; line-height: 1.65; color: #111827; margin: 0;">
            Accommodation is included for non-SAARC delegates; accommodation options for SAARC delegates can be shared upon request.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Approved Conference Tracks -->
  <section class="section-light" style="padding-top: 3rem; padding-bottom: 3rem;">
    <div class="container">
      <div class="reveal-up" style="text-align: left;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
          <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
          <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
            Conference Research Tracks
          </h2>
        </div>

        <p style="font-size: 1rem; line-height: 1.65; color: #111827; margin: 0 0 1.25rem 0;">
          The conference welcomes original research contributions in the following seven approved technical tracks:
        </p>

        <ol style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; display: flex; flex-direction: column; gap: 0.9rem;">
          <?php foreach (($conferenceData['tracks'] ?? []) as $idx => $track): ?>
          <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;"><?= (int)($idx + 1) ?></span>
            <span style="font-size: 1rem; line-height: 1.65; color: #111827;"><?= e($track['title']) ?></span>
          </li>
          <?php endforeach; ?>
        </ol>

        <p style="font-size: 1rem; line-height: 1.65; color: #111827; margin: 0 0 1.75rem 0;">
          Researchers are encouraged to submit original contributions addressing contemporary challenges and innovative solutions within these themes.
        </p>

        <button type="button" onclick="goToSection('tracks', 'home', 'Tracks')" class="btn-primary"
          style="padding: 0.875rem 1.75rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
          View Tracks <?= render_icon('arrow-right') ?>
        </button>
      </div>
    </div>
  </section>

  <!-- Paper Submission Guidelines, Procedure & Publication Opportunities -->
  <section class="section-white" style="padding-top: 3rem; padding-bottom: 3.5rem;">
    <div class="container">
      <div class="reveal-up" style="text-align: left; display: flex; flex-direction: column; gap: 3rem;">

        <!-- 1. Submission Guidelines for the Authors -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
              Submission Guidelines for the Authors
            </h2>
          </div>

          <!-- Prescribed Template Highlight Card -->
          <div style="background: rgba(18, 124, 111, 0.06); border: 1px solid rgba(18, 124, 111, 0.22); border-radius: 1rem; padding: 1.25rem 1.5rem; margin-bottom: 1.75rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div style="max-width: 44rem;">
              <p style="font-size: 0.9375rem; font-weight: 700; color: var(--color-primary-800); margin: 0 0 0.35rem 0;">
                Prescribed Conference Paper Template (Mandatory)
              </p>
              <p style="font-size: 0.9375rem; line-height: 1.6; color: #111827; margin: 0;">
                The author(s) shall strictly follow the template meant for submission. Any paper which does not follow the prescribed template shall be <strong>desk rejected</strong>.
              </p>
            </div>
            <a href="https://authstaging.wpengine.com/wp-content/uploads/2020/12/TF_Template_Word_Windows_2016.zip"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-amber"
               style="padding: 0.75rem 1.35rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; flex-shrink: 0;">
              <?= render_icon('download') ?> Download Word Template (.zip)
            </a>
          </div>

          <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <!-- Requirement 1: Manuscript Format & Template -->
            <div style="display: flex; align-items: flex-start; gap: 0.875rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.15rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">1</span>
              <div style="min-width: 0;">
                <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Manuscript Format &amp; Template Compliance</h3>
                <ul style="margin: 0; padding-left: 1.25rem; font-size: 1rem; line-height: 1.65; color: #111827; display: flex; flex-direction: column; gap: 0.3rem;">
                  <li>Manuscripts are to be submitted in <strong>Microsoft Word</strong>.</li>
                  <li>The submission template for this conference is available at: <a href="https://authstaging.wpengine.com/wp-content/uploads/2020/12/TF_Template_Word_Windows_2016.zip" target="_blank" rel="noopener noreferrer" style="color: var(--color-primary-700); font-weight: 600; text-decoration: underline; text-underline-offset: 3px; word-break: break-all;">TF_Template_Word_Windows_2016.zip</a>.</li>
                  <li>Any paper which does not follow the template given above shall be <strong>desk rejected</strong>.</li>
                </ul>
              </div>
            </div>

            <!-- Requirement 2: Abstract, Graphical Abstract, Keywords & Word Limit -->
            <div style="display: flex; align-items: flex-start; gap: 0.875rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.15rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">2</span>
              <div style="min-width: 0;">
                <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Abstract, Keywords &amp; Word Limit</h3>
                <ul style="margin: 0 0 0.6rem 0; padding-left: 1.25rem; font-size: 1rem; line-height: 1.65; color: #111827; display: flex; flex-direction: column; gap: 0.3rem;">
                  <li><strong>Length of abstract:</strong> 200&ndash;250 words. The author may choose to add a graphical abstract.</li>
                  <li><strong>Keywords:</strong> The authors shall add up to 5 keywords in the paper.</li>
                  <li><strong>Word limit:</strong> The word limit for each paper is <strong>9,000 words</strong>, including text, tables, captions, and references.</li>
                </ul>
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; font-size: 0.875rem; font-weight: 600;">
                  <a href="<?= asset_url('assets/images/graphical%20abstract/Graphical%20Abstract%20Template.pptx') ?>" download="Graphical_Abstract_Template.pptx" style="color: var(--color-primary-700); text-decoration: underline; text-underline-offset: 3px;">
                    Optional Graphical Abstract Template (.pptx)
                  </a>
                  <span style="color: #6B7280;">|</span>
                  <a href="<?= asset_url('assets/images/graphical%20abstract/view%20sample.jpg') ?>" target="_blank" rel="noopener noreferrer" style="color: var(--color-primary-700); text-decoration: underline; text-underline-offset: 3px;">
                    View Graphical Abstract Sample
                  </a>
                </div>
              </div>
            </div>

            <!-- Requirement 3: Bibliography Format & Zotero -->
            <div style="display: flex; align-items: flex-start; gap: 0.875rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.15rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">3</span>
              <div style="min-width: 0;">
                <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Bibliography Format</h3>
                <p style="margin: 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                  The author shall strictly follow the bibliography format for the journal &ldquo;<strong>Science and Technology for the Built Environment</strong>&rdquo;. The formatting of the bibliography can be done using the support of <a href="https://www.zotero.org/" target="_blank" rel="noopener noreferrer" style="color: var(--color-primary-700); font-weight: 600; text-decoration: underline; text-underline-offset: 3px;">Zotero (www.zotero.org)</a> software, its browser extension, and the corresponding Word Plugin.
                </p>
              </div>
            </div>

            <!-- Requirement 4: Double-Blind Peer Review & Camera Ready Copy -->
            <div style="display: flex; align-items: flex-start; gap: 0.875rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.15rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">4</span>
              <div style="min-width: 0;">
                <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Double-Blind Peer Review &amp; Camera Ready Copy (CRC)</h3>
                <p style="margin: 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                  The peer review of the paper submitted by the author(s) will be <strong>double blind</strong>. Therefore, in the first phase, the author(s) shall <strong>not</strong> include any name(s), affiliation(s), or acknowledgement(s) in the submitted paper. After the process of peer-review, the decision by the review committee, and selection by the organising committee, the author shall be asked to submit a &ldquo;<strong>camera ready copy</strong>&rdquo; (CRC), wherein the names of the author(s), affiliation(s), and acknowledgement(s) can be mentioned, while adhering to the 9,000-word limit given above.
                </p>
              </div>
            </div>

            <!-- Requirement 5: Indemnification -->
            <div style="display: flex; align-items: flex-start; gap: 0.875rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.15rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">5</span>
              <div style="min-width: 0;">
                <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Indemnification</h3>
                <p style="margin: 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                  The decision of the review committee, the organising committee, and the publisher (while publishing the paper) is final. The author must agree with this clause.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Ethical Considerations -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
              Ethical Considerations
            </h2>
          </div>

          <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div>
              <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Authorship</h3>
              <p style="margin: 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                Authors must give credit through references or notes to the original author of any idea or concept presented, including direct quotations and paraphrases.
              </p>
            </div>

            <div>
              <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Publication or Presentation History</h3>
              <p style="margin: 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                If material in your presentation has been published, presented, or accepted for publication or presentation, this must be disclosed and may make your submission ineligible. The decision of the review committee and the organising committee will be final in such matters.
              </p>
            </div>

            <div>
              <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">Self-Plagiarism (Duplicate Publications)</h3>
              <p style="margin: 0 0 0.6rem 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                Self-plagiarism involves presenting earlier published material as original. It must be transparent and limited. Covert self-plagiarism is a serious ethical transgression. Types include:
              </p>
              <ul style="margin: 0; padding-left: 1.25rem; font-size: 1rem; line-height: 1.65; color: #111827; display: flex; flex-direction: column; gap: 0.35rem;">
                <li><strong>Covert duplicate publication/presentation:</strong> Submitting a previously published paper to a journal or conference.</li>
                <li><strong>Covert redundant publication:</strong> Reusing previously published data in a new publication without disclosure.</li>
                <li><strong>Covert text recycling:</strong> Reusing portions of previously published text without referencing the original.</li>
                <li><strong>Covert fragmented publication (salami strategy):</strong> Breaking a complex study into multiple components and publishing each separately.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- 3. A Note About Generative AI -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
              A Note About Generative AI
            </h2>
          </div>

          <p style="margin: 0 0 1rem 0; font-size: 1rem; line-height: 1.65; color: #111827;">
            The Publications Committee recommends the following policies:
          </p>

          <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div>
              <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">AI and Authorship</h3>
              <p style="margin: 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                AI software (e.g., ChatGPT) must not be listed as an author. As per COPE guidelines, AI cannot take responsibility for submitted work, assert conflicts of interest, or manage copyright agreements.
              </p>
            </div>

            <div>
              <h3 class="font-display font-bold" style="font-size: 1.0625rem; color: #111827; margin: 0 0 0.35rem 0;">AI Use Within an Article</h3>
              <p style="margin: 0 0 0.75rem 0; font-size: 1rem; line-height: 1.65; color: #111827;">
                When AI tools are used in the research workflow, this must be noted in the Methods section (or Acknowledgments if no Methods section exists). APA style recommends the following format:
              </p>
              <div style="background: #F9FAFB; border: 1px solid var(--color-border); border-left: 4px solid var(--color-primary-700); border-radius: 0.75rem; padding: 1rem 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.9375rem; line-height: 1.6; color: #111827;">
                <p style="margin: 0;"><strong>In-text example:</strong> &ldquo;When prompted with &lsquo;Is the left-brain right brain divide real or a metaphor?&rsquo; the ChatGPT-generated text indicated... (OpenAI, 2023).&rdquo;</p>
                <p style="margin: 0; overflow-wrap: anywhere;"><strong>Reference:</strong> OpenAI (2023). ChatGPT (Mar 14 version) [Large language model]. <a href="https://chat.openai.com/chat" target="_blank" rel="noopener noreferrer" style="color: var(--color-primary-700); text-decoration: underline;">https://chat.openai.com/chat</a></p>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. Formatting of Citations and References -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
              Formatting of Citations and References
            </h2>
          </div>

          <p style="margin: 0 0 1rem 0; font-size: 1rem; line-height: 1.65; color: #111827;">
            The author(s) shall follow the <strong>author-year citation format</strong>. A paper written by a single author shall be cited as <code>(Pakhale 2023)</code>, for two authors as <code>(Topsakal and Akinci 2023)</code>, and for three and more authors as <code>(Wang et al. 2023)</code>. Furthermore, the bibliographic section for such citations can be formatted as shown below:
          </p>

          <div style="background: #F9FAFB; border: 1px solid var(--color-border); border-radius: 0.75rem; padding: 1.15rem 1.35rem; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.9375rem; line-height: 1.6; color: #111827;">
            <p style="margin: 0;">Pakhale, K. 2023. Large Language Models and Information Retrieval. SSRN Scholarly Paper, Rochester, NY: Social Science Research Network.</p>
            <p style="margin: 0;">Topsakal, O., and T. C. Akinci. 2023. Creating Large Language Model Applications Utilizing LangChain: A Primer on Developing LLM Apps Fast. <em>International Conference on Applied Engineering and Natural Sciences</em>, 1(1):1050&ndash;1056.</p>
            <p style="margin: 0;">Wang, L., C. Lyu, T. Ji, Z. Zhang, D. Yu, S. Shi, and Z. Tu. 2023. Document-Level Machine Translation with Large Language Models. arXiv.</p>
          </div>
        </div>

        <!-- 5. Submission Procedure -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
              Submission Procedure
            </h2>
          </div>

          <ol style="list-style: none; padding: 0; margin: 0 0 1.25rem 0; display: flex; flex-direction: column; gap: 0.875rem;">
            <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">1</span>
              <span style="font-size: 1rem; line-height: 1.65; color: #111827;">Log in to or register on the <a href="<?= e($config['cmt_submission_url'] ?? 'https://cmt3.research.microsoft.com/ICAIESF2027') ?>" target="_blank" rel="noopener noreferrer" style="color: var(--color-primary-700); font-weight: 700; text-decoration: underline; text-underline-offset: 3px;">Microsoft CMT Portal</a>.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">2</span>
              <span style="font-size: 1rem; line-height: 1.65; color: #111827;">In the &ldquo;Type to Filter&rdquo; field, enter &ldquo;ICAIESF 2027&rdquo; (or use the direct submission portal link).</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">3</span>
              <span style="font-size: 1rem; line-height: 1.65; color: #111827;">Select the conference and proceed with &ldquo;Create New Submission&rdquo;.</span>
            </li>
            <li style="display: flex; align-items: flex-start; gap: 0.75rem;">
              <span style="width: 1.625rem; height: 1.625rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700); font-weight: 700; font-size: 0.875rem;">4</span>
              <span style="font-size: 1rem; line-height: 1.65; color: #111827;">Submit your anonymized Microsoft Word manuscript (with 200&ndash;250 word abstract, up to 5 keywords, optional graphical abstract, and strict adherence to the prescribed template and 9,000-word limit).</span>
            </li>
          </ol>

          <div style="margin-top: 1.5rem; margin-bottom: 1.25rem; display: flex; flex-wrap: wrap; gap: 0.75rem;">
            <a href="<?= e($config['cmt_submission_url'] ?? 'https://cmt3.research.microsoft.com/ICAIESF2027') ?>" target="_blank" rel="noopener noreferrer" class="btn-amber"
              style="padding: 0.875rem 1.75rem; font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
              Go to Microsoft CMT Portal <?= render_icon('arrow-right') ?>
            </a>
            <a href="https://authstaging.wpengine.com/wp-content/uploads/2020/12/TF_Template_Word_Windows_2016.zip" target="_blank" rel="noopener noreferrer" class="btn-outline-teal"
              style="padding: 0.875rem 1.5rem; font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
              <?= render_icon('download') ?> Download Paper Template
            </a>
          </div>

          <p style="font-size: 1rem; line-height: 1.65; color: #111827; margin: 0;">
            Please ensure that all submission components comply with the prescribed requirements before submitting your work.
          </p>
        </div>

        <!-- 6. Publication Opportunities -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <div style="width: 4px; height: 1.25rem; border-radius: 9999px; background: var(--color-primary-700); flex-shrink: 0;"></div>
            <h2 class="font-display font-bold uppercase" style="font-size: 1.375rem; color: #111827; margin: 0;">
              Publication Opportunities
            </h2>
          </div>

          <div style="display: flex; flex-direction: column; gap: 1rem; font-size: 1rem; line-height: 1.65; color: #111827;">
            <p style="margin: 0;">
              Participating authors will have the opportunity to submit their full-length articles to special issues of selected journals, subject to the respective journal&rsquo;s peer-review and publication policies.
            </p>
            <p style="margin: 0;">
              The following journal has been identified for the publication opportunity:
            </p>
            <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
              <span style="width: 1.375rem; height: 1.375rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.2rem; background: rgba(18, 124, 111, 0.12); color: var(--color-primary-700);">
                <?= render_icon('check') ?>
              </span>
              <span style="font-weight: 600; color: #111827;">
                <a href="https://www.tandfonline.com/journals/uhvc21" target="_blank" rel="noopener noreferrer" style="color: var(--color-primary-700); text-decoration: underline; text-underline-offset: 3px;">Science and Technology for the Built Environment</a> &ndash; Taylor &amp; Francis
              </span>
            </div>
            <p style="margin: 0;">
              Additional journal details will be announced through the conference website.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>
