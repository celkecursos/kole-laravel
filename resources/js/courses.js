/* ============================================================
   celke/kole-laravel — course components (imported by kole.js; same rules:
   delegated events where the event bubbles, no eval, no inline style
   attribute, text through textContent).

   - [data-kl-video]        VideoPlayer: the controls over the native <video>, or Vimeo's
                            player (data-kl-video="vimeo") through its messages
   - [data-kl-lessons-toggle] LessonList: opens/closes a module
   - [data-kl-qa]           QaList: show/hide the answers, the reply box
   - [data-kl-perm]         PermissionMatrix: the group's checkbox follows its permissions
   ============================================================ */

import { msg } from './messages.js';

const doc = document;
const STORAGE = 'kl-video:';

/* ---------------- VideoPlayer ---------------- */

/** `75` → `1:15` · `3725` → `1:02:05` (same as kole-react's formatVideoTime). */
export function formatVideoTime(seconds) {
  if (!Number.isFinite(seconds) || seconds < 0) seconds = 0;
  const s = Math.floor(seconds % 60);
  const m = Math.floor(seconds / 60) % 60;
  const h = Math.floor(seconds / 3600);
  const pad = (n) => String(n).padStart(2, '0');
  return h ? `${h}:${pad(m)}:${pad(s)}` : `${m}:${pad(s)}`;
}

const readSaved = (key) => {
  if (!key) return 0;
  try {
    return Number(localStorage.getItem(STORAGE + key)) || 0;
  } catch {
    return 0;
  }
};
// the app's saved position (data-resume-at, e.g. from the database) wins over the browser's
const savedOf = (box) => (box.hasAttribute('data-resume-at') ? Number(box.getAttribute('data-resume-at')) || 0 : readSaved(box.getAttribute('data-resume-key')));
const writeSaved = (key, seconds) => {
  if (!key) return;
  try {
    if (seconds === null) localStorage.removeItem(STORAGE + key);
    else localStorage.setItem(STORAGE + key, String(Math.floor(seconds)));
  } catch {
    /* private mode: just doesn't remember */
  }
};

const t = (key, values) => msg('videoPlayer.' + key, values);
const swap = (box, name, on) => box.querySelectorAll(`[data-kl-video-icon="${name}"]`).forEach((el) => (el.hidden = !on));

function startVideo(box) {
  if (box.klVideo) return;
  const video = box.querySelector('video');
  if (!video) return;
  const q = (sel) => box.querySelector(sel);
  const seek = q('[data-kl-video-seek]');
  const volume = q('[data-kl-video-volume]');
  const time = q('[data-kl-video-time]');
  const big = q('.kl-video-big');
  const resume = q('[data-kl-video-resume]');
  const speedButton = q('[data-kl-video-speed]');
  const menu = speedButton && doc.getElementById(speedButton.getAttribute('aria-controls'));
  const captions = q('[data-kl-video-captions]');
  const pip = q('[data-kl-video-pip]');
  const key = box.getAttribute('data-resume-key');
  const startAt = Number(box.getAttribute('data-start-at')) || 0;
  let rates = {};
  try {
    rates = JSON.parse(box.getAttribute('data-rates') || '{}');
  } catch {
    /* default labels */
  }
  const rate = (s) => rates[String(s)] ?? `${s}×`;
  const speeds = Object.keys(rates).map(Number);
  let hideTimer;
  let lastSave = 0;
  let captionsOn = !!captions && captions.getAttribute('aria-pressed') === 'true';

  const state = {
    toggle() {
      if (video.paused) video.play().catch(() => undefined);
      else video.pause();
    },
    seekTo(s) {
      if (!Number.isFinite(video.duration)) return;
      video.currentTime = Math.min(Math.max(0, s), video.duration);
      paintTime();
    },
    volume(v) {
      video.volume = Math.min(1, Math.max(0, v));
      video.muted = video.volume === 0;
    },
    mute() {
      video.muted = !video.muted;
      if (!video.muted && video.volume === 0) video.volume = 0.5;
    },
    speed(s) {
      video.playbackRate = s;
      speedButton.textContent = rate(s);
      speedButton.setAttribute('aria-label', `${t('speed')}: ${s === 1 ? t('normal') : rate(s)}`);
      menu?.querySelectorAll('[data-kl-video-rate]').forEach((b) => {
        const on = Number(b.getAttribute('data-kl-video-rate')) === s;
        b.setAttribute('aria-checked', on ? 'true' : 'false');
        const check = b.querySelector('[data-kl-video-check]');
        if (check) check.hidden = !on;
      });
      state.menu(false);
    },
    stepSpeed(dir) {
      const i = speeds.indexOf(video.playbackRate);
      const next = speeds[Math.min(speeds.length - 1, Math.max(0, (i < 0 ? speeds.indexOf(1) : i) + dir))];
      if (next !== undefined) state.speed(next);
    },
    menu(open) {
      if (!menu) return;
      menu.hidden = !open;
      speedButton.setAttribute('aria-expanded', open ? 'true' : 'false');
      paintIdle();
    },
    captions(on) {
      captionsOn = on;
      if (captions) {
        captions.classList.toggle('is-on', on);
        captions.setAttribute('aria-pressed', on ? 'true' : 'false');
        captions.setAttribute('aria-label', t(on ? 'captionsOff' : 'captions'));
      }
      const list = Array.from(video.textTracks);
      const chosen = Array.from(video.querySelectorAll('track')).findIndex((k) => k.default);
      list.forEach((track, i) => (track.mode = on && i === (chosen >= 0 ? chosen : 0) ? 'showing' : 'hidden'));
    },
    fullscreen() {
      if (doc.fullscreenElement) doc.exitFullscreen().catch(() => undefined);
      else box.requestFullscreen?.().catch(() => undefined);
    },
    async pip() {
      try {
        if (doc.pictureInPictureElement) await doc.exitPictureInPicture();
        else await video.requestPictureInPicture();
      } catch {
        /* not allowed now */
      }
    },
    wake() {
      box.classList.remove('is-idle');
      clearTimeout(hideTimer);
      hideTimer = setTimeout(() => {
        box.dataset.idle = '1';
        paintIdle();
      }, 2500);
      delete box.dataset.idle;
    },
  };
  box.klVideo = state;

  function paintIdle() {
    const playing = !video.paused;
    box.classList.toggle('is-idle', playing && box.dataset.idle === '1' && (!menu || menu.hidden));
  }
  function paintTime() {
    const d = Number.isFinite(video.duration) ? video.duration : 0;
    const c = video.currentTime;
    seek.max = String(d || 0);
    seek.value = String(c);
    seek.disabled = !d;
    seek.style.setProperty('--kl-video-progress', `${d ? (c / d) * 100 : 0}%`);
    seek.setAttribute('aria-valuetext', t('time', { current: formatVideoTime(c), duration: formatVideoTime(d) }));
    time.textContent = `${formatVideoTime(c)} / ${formatVideoTime(d)}`;
  }
  function paintPlaying() {
    const playing = !video.paused;
    box.classList.toggle('is-playing', playing);
    big.hidden = playing || box.classList.contains('has-error');
    box.querySelectorAll('[data-kl-video-play]').forEach((b) => {
      if (b !== big) b.setAttribute('aria-label', t(playing ? 'pause' : 'play'));
    });
    swap(box, 'play', !playing);
    swap(box, 'pause', playing);
    if (!playing) {
      delete box.dataset.idle;
      paintIdle();
    }
  }
  function paintVolume() {
    const quiet = video.muted || video.volume === 0;
    volume.value = String(quiet ? 0 : video.volume);
    volume.style.setProperty('--kl-video-progress', `${(quiet ? 0 : video.volume) * 100}%`);
    q('[data-kl-video-mute]').setAttribute('aria-label', t(quiet ? 'unmute' : 'mute'));
    swap(box, 'loud', !quiet);
    swap(box, 'quiet', quiet);
  }
  function showResume(seconds) {
    if (!resume) return;
    resume.hidden = seconds === null;
    if (seconds !== null) resume.querySelector('[data-kl-video-resumed]').textContent = t('resumedAt', { time: formatVideoTime(seconds) });
  }

  if (pip && !(doc.pictureInPictureEnabled ?? false)) pip.hidden = true;

  video.addEventListener('play', () => {
    big.classList.add('is-paused');
    showResume(null);
    paintPlaying();
    state.wake();
  });
  video.addEventListener('pause', () => {
    paintPlaying();
    writeSaved(key, video.currentTime);
  });
  video.addEventListener('ended', () => {
    writeSaved(key, null);
    box.dispatchEvent(new CustomEvent('kl-video-ended', { bubbles: true }));
  });
  const onMetadata = () => {
    video.playbackRate = Number(video.playbackRate) || 1;
    const saved = savedOf(box);
    // near the end (last 10 s, or last 10% of a short video) starts over
    if (saved > 3 && saved < video.duration - Math.min(10, video.duration * 0.1)) {
      video.currentTime = saved;
      showResume(saved);
    } else if (startAt) video.currentTime = startAt;
    paintTime();
  };
  video.addEventListener('loadedmetadata', onMetadata);
  if (video.readyState >= 1) onMetadata();
  video.addEventListener('timeupdate', () => {
    paintTime();
    box.dispatchEvent(new CustomEvent('kl-video-progress', { bubbles: true, detail: { seconds: video.currentTime, duration: video.duration } }));
    if (key && Math.abs(video.currentTime - lastSave) >= 5) {
      lastSave = video.currentTime;
      writeSaved(key, video.currentTime);
    }
  });
  video.addEventListener('volumechange', paintVolume);
  const fail = () => {
    box.classList.add('has-error');
    q('[data-kl-video-error]').hidden = false;
    big.hidden = true;
  };
  video.addEventListener('error', fail);
  video.querySelector('source:last-of-type')?.addEventListener('error', fail);
  video.addEventListener('click', () => state.toggle());
  video.addEventListener('dblclick', () => state.fullscreen());

  // captions: only the chosen track shows; the lines sit above the control bar (at 80% of the height)
  const lift = (e) => {
    for (const cue of Array.from(e.target.activeCues ?? [])) {
      if (!('line' in cue)) continue;
      if (cue.snapToLines || cue.line !== 80) {
        cue.snapToLines = false;
        cue.line = 80;
        cue.lineAlign = 'end';
      }
    }
  };
  Array.from(video.textTracks).forEach((track) => track.addEventListener('cuechange', lift));
  state.captions(captionsOn);

  box.addEventListener('mousemove', () => state.wake());
  box.addEventListener('mouseleave', () => {
    if (!video.paused) {
      box.dataset.idle = '1';
      paintIdle();
    }
  });
  seek.addEventListener('input', () => state.seekTo(Number(seek.value)));
  volume.addEventListener('input', () => state.volume(Number(volume.value)));
  box.addEventListener('keydown', (e) => onKey(box, e));
  paintTime();
}

/* Vimeo's player (iframe): no SDK, just the messages of its player API (postMessage). Knows
   when it plays, pauses, moves and ends; "From the start" sends setCurrentTime. */
function startVimeo(box) {
  if (box.klVideo) return;
  const frame = box.querySelector('iframe');
  if (!frame) return;
  const key = box.getAttribute('data-resume-key');
  const resume = box.querySelector('[data-kl-video-resume]');
  let lastSave = 0;
  const pending = frame.getAttribute('data-kl-video-src');
  if (pending) {
    const url = new URL(pending, location.href);
    const saved = savedOf(box);
    if (saved > 3) {
      url.hash = `t=${Math.floor(saved)}s`;
      resume.querySelector('[data-kl-video-resumed]').textContent = t('resumedAt', { time: formatVideoTime(saved) });
      resume.hidden = false;
    }
    frame.src = url.href;
  }
  const origin = new URL(frame.src, location.href).origin;
  const send = (method, value) => frame.contentWindow?.postMessage(JSON.stringify(value === undefined ? { method } : { method, value }), origin);
  const hideResume = () => resume && (resume.hidden = true);
  const subscribe = () => ['play', 'pause', 'timeupdate', 'ended'].forEach((name) => send('addEventListener', name));
  // "ready" may have come before this script: asks again once the page in the iframe has loaded
  frame.addEventListener('load', subscribe);
  window.addEventListener('message', (e) => {
    if (e.origin !== origin || e.source !== frame.contentWindow) return;
    let m;
    try {
      m = typeof e.data === 'string' ? JSON.parse(e.data) : e.data;
    } catch {
      return;
    }
    if (!m || typeof m !== 'object' || !m.event) return;
    const seconds = m.data?.seconds ?? 0;
    switch (m.event) {
      case 'ready':
        subscribe();
        break;
      case 'play':
        hideResume();
        break;
      case 'pause':
        writeSaved(key, seconds);
        break;
      case 'timeupdate':
        box.dispatchEvent(new CustomEvent('kl-video-progress', { bubbles: true, detail: { seconds, duration: m.data?.duration ?? 0 } }));
        if (key && Math.abs(seconds - lastSave) >= 5) {
          lastSave = seconds;
          writeSaved(key, seconds);
        }
        break;
      case 'ended':
        writeSaved(key, null);
        box.dispatchEvent(new CustomEvent('kl-video-ended', { bubbles: true }));
        break;
    }
  });
  box.klVideo = { seekTo: (s) => send('setCurrentTime', s), menu() {} };
}

function onKey(box, e) {
  const s = box.klVideo;
  const video = box.querySelector('video');
  const target = e.target;
  const onRange = target.matches('input[type=range]');
  const onButton = target.matches('button');
  s.wake();
  switch (e.key) {
    case ' ':
    case 'k':
      if (onButton && e.key === ' ') return;
      e.preventDefault();
      s.toggle();
      break;
    case 'ArrowLeft':
    case 'ArrowRight':
      if (onRange) return;
      e.preventDefault();
      s.seekTo(video.currentTime + (e.key === 'ArrowLeft' ? -5 : 5));
      break;
    case 'j':
    case 'l':
      s.seekTo(video.currentTime + (e.key === 'j' ? -10 : 10));
      break;
    case 'ArrowUp':
    case 'ArrowDown':
      if (onRange) return;
      e.preventDefault();
      s.volume(video.volume + (e.key === 'ArrowUp' ? 0.1 : -0.1));
      break;
    case 'm':
      s.mute();
      break;
    case 'f':
      s.fullscreen();
      break;
    case 'c':
      if (box.querySelector('[data-kl-video-captions]')) s.captions(box.querySelector('[data-kl-video-captions]').getAttribute('aria-pressed') !== 'true');
      break;
    case '>':
      s.stepSpeed(1);
      break;
    case '<':
      s.stepSpeed(-1);
      break;
    case 'Escape':
      s.menu(false);
      break;
  }
}

function videoClick(t) {
  const box = t.closest('[data-kl-video]');
  if (!box?.klVideo) return false;
  const s = box.klVideo;
  const button = t.closest('button');
  if (!button) return false;
  if (button.matches('[data-kl-video-play]')) s.toggle();
  else if (button.matches('[data-kl-video-mute]')) s.mute();
  else if (button.matches('[data-kl-video-speed]')) s.menu(button.getAttribute('aria-expanded') !== 'true');
  else if (button.matches('[data-kl-video-rate]')) s.speed(Number(button.getAttribute('data-kl-video-rate')));
  else if (button.matches('[data-kl-video-captions]')) s.captions(button.getAttribute('aria-pressed') !== 'true');
  else if (button.matches('[data-kl-video-pip]')) s.pip();
  else if (button.matches('[data-kl-video-fullscreen]')) s.fullscreen();
  else if (button.matches('[data-kl-video-restart]')) {
    s.seekTo(0);
    writeSaved(box.getAttribute('data-resume-key'), null);
    const resume = box.querySelector('[data-kl-video-resume]');
    if (resume) resume.hidden = true;
    // the app that saves the position (resumeAt) learns it went back to the start
    box.dispatchEvent(new CustomEvent('kl-video-progress', { bubbles: true, detail: { seconds: 0, duration: box.querySelector('video')?.duration || 0 } }));
  } else return false;
  return true;
}

function onFullscreenChange() {
  doc.querySelectorAll('[data-kl-video]').forEach((box) => {
    const full = doc.fullscreenElement === box;
    box.classList.toggle('is-fullscreen', full);
    const b = box.querySelector('[data-kl-video-fullscreen]');
    b?.setAttribute('aria-label', t(full ? 'exitFullscreen' : 'fullscreen'));
    swap(box, 'enter', !full);
    swap(box, 'exit', full);
  });
}

/* ---------------- LessonList ---------------- */

function toggleModule(button) {
  const panel = doc.getElementById(button.getAttribute('aria-controls'));
  const open = button.getAttribute('aria-expanded') !== 'true';
  button.setAttribute('aria-expanded', open ? 'true' : 'false');
  if (panel) panel.hidden = !open;
  button.closest('.kl-lessons-module')?.classList.toggle('is-open', open);
}

/* ---------------- QaList ---------------- */

function toggleAnswers(button) {
  const list = doc.getElementById(button.getAttribute('aria-controls'));
  const open = button.getAttribute('aria-expanded') !== 'true';
  button.setAttribute('aria-expanded', open ? 'true' : 'false');
  if (list) list.hidden = !open;
  button.querySelector('[data-kl-qa-icon="down"]').hidden = open;
  button.querySelector('[data-kl-qa-icon="up"]').hidden = !open;
  button.querySelector('[data-kl-qa-label]').textContent = button.getAttribute(open ? 'data-hide' : 'data-show');
}

function openReply(item, open) {
  const form = item.querySelector('[data-kl-qa-form]');
  const reply = item.querySelector('[data-kl-qa-reply]');
  if (!form) return;
  form.hidden = !open;
  if (reply) reply.hidden = open;
  if (open) {
    const area = form.querySelector('textarea');
    if (area) {
      area.value = '';
      area.focus();
    }
    syncSend(form);
  } else reply?.focus();
}

function syncSend(form) {
  const area = form.querySelector('textarea');
  const send = form.querySelector('button[type=submit]');
  if (send) send.disabled = !area?.value.trim();
}

/* ---------------- PermissionMatrix ---------------- */

function syncGroup(group, role) {
  const cells = group.querySelectorAll(`[data-kl-perm-role="${CSS.escape(role)}"]`);
  const all = group.querySelector(`[data-kl-perm-all="${CSS.escape(role)}"]`);
  if (!all) return;
  const count = Array.from(cells).filter((c) => c.checked).length;
  all.checked = cells.length > 0 && count === cells.length;
  all.indeterminate = count > 0 && count < cells.length;
}

function permissionChange(input) {
  const matrix = input.closest('[data-kl-perm]');
  const group = input.closest('[data-kl-perm-group]');
  if (!matrix || !group) return;
  let role;
  let permissions;
  if (input.hasAttribute('data-kl-perm-all')) {
    role = input.getAttribute('data-kl-perm-all');
    const cells = Array.from(group.querySelectorAll(`[data-kl-perm-role="${CSS.escape(role)}"]`));
    cells.forEach((c) => (c.checked = input.checked));
    permissions = cells.map((c) => c.value);
  } else {
    role = input.getAttribute('data-kl-perm-role');
    permissions = [input.value];
  }
  syncGroup(group, role);
  matrix.dispatchEvent(new CustomEvent('kl-permission-change', { bubbles: true, detail: { role, permissions, granted: input.checked } }));
}

/* ---------------- start ---------------- */

export function startCourses(root = doc) {
  root.querySelectorAll('[data-kl-video]').forEach((box) => (box.getAttribute('data-kl-video') === 'vimeo' ? startVimeo(box) : startVideo(box)));
  root.querySelectorAll('[data-kl-indeterminate]').forEach((el) => (el.indeterminate = true));
}

export function startCourseEvents() {
  doc.addEventListener('fullscreenchange', onFullscreenChange);
  doc.addEventListener('click', (e) => {
    const target = e.target instanceof Element ? e.target : null;
    if (!target) return;
    // a click outside closes the open speed menus
    doc.querySelectorAll('[data-kl-video]').forEach((box) => {
      if (!box.contains(target) || !target.closest('.kl-video-speed')) box.klVideo?.menu(false);
    });
    if (videoClick(target)) return;
    const module = target.closest('[data-kl-lessons-toggle]');
    if (module) return toggleModule(module);
    const answers = target.closest('[data-kl-qa-toggle]');
    if (answers) return toggleAnswers(answers);
    const reply = target.closest('[data-kl-qa-reply]');
    if (reply) return openReply(reply.closest('[data-kl-qa-item]'), true);
    const cancel = target.closest('[data-kl-qa-cancel]');
    if (cancel) return openReply(cancel.closest('[data-kl-qa-item]'), false);
  });
  doc.addEventListener('input', (e) => {
    const form = e.target instanceof Element ? e.target.closest('[data-kl-qa-form]') : null;
    if (form) syncSend(form);
  });
  doc.addEventListener('change', (e) => {
    const input = e.target instanceof Element ? e.target.closest('[data-kl-perm-all], [data-kl-perm-role]') : null;
    if (input) permissionChange(input);
  });
}
