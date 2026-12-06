-- ABBC3 GIF -> SVG icon migration for existing boards
-- IntegraMOD 3 (IM3)
--
-- Updates the phpbb_bbcodes.bbcode_image column to reference the shared
-- Font Awesome SVG assets under assets/svgs instead of the legacy GIFs in
-- styles/abbcode/images. Paths are relative to styles/abbcode/images/ which
-- is how the ABBC3 toolbar template builds the icon URL.
--
-- Dead/obsolete services are removed entirely. Rows are matched on both
-- bbcode_tag AND bbcode_image so unrelated custom bbcodes are never touched.
--
-- NOTE: Replace the phpbb_ prefix below with your own table prefix if different.

-- ---------------------------------------------------------------------------
-- 1) Re-point kept formatting / media icons to SVG
-- ---------------------------------------------------------------------------
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/list.svg'              WHERE bbcode_tag = 'listitem'      AND bbcode_image = 'listitem.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/list-ol.svg'           WHERE bbcode_tag = 'listo'         AND bbcode_image = 'listo.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/list-ul.svg'           WHERE bbcode_tag = 'listb'         AND bbcode_image = 'listb.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/text-slash.svg'        WHERE bbcode_tag = 'plain'         AND bbcode_image = 'plain.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/paste.svg'             WHERE bbcode_tag = 'paste'         AND bbcode_image = 'paste.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/copy.svg'              WHERE bbcode_tag = 'copy'          AND bbcode_image = 'copy.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/scissors.svg'          WHERE bbcode_tag = 'cut'           AND bbcode_image = 'cut.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/grip-lines.svg'        WHERE bbcode_tag = 'tabs'          AND bbcode_image = 'tabs.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/minus.svg'             WHERE bbcode_tag = 'hr'            AND bbcode_image = 'hr.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/strikethrough.svg'     WHERE bbcode_tag = 's'             AND bbcode_image = 'strike.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/superscript.svg'       WHERE bbcode_tag = 'sup'           AND bbcode_image = 'sup.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/subscript.svg'         WHERE bbcode_tag = 'sub'           AND bbcode_image = 'sub.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/sun.svg'               WHERE bbcode_tag = 'glow='         AND bbcode_image = 'glow.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/clone.svg'             WHERE bbcode_tag = 'shadow='       AND bbcode_image = 'shadow.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/circle-half-stroke.svg' WHERE bbcode_tag = 'dropshadow='  AND bbcode_image = 'dropshadow.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/droplet.svg'           WHERE bbcode_tag = 'blur='         AND bbcode_image = 'blur.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/wave-square.svg'       WHERE bbcode_tag = 'wave='         AND bbcode_image = 'wave.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/wind.svg'              WHERE bbcode_tag = 'fade'          AND bbcode_image = 'fade.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/fill-drip.svg'         WHERE bbcode_tag = 'grad'          AND bbcode_image = 'grad.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/align-justify.svg'     WHERE bbcode_tag = 'align=justify' AND bbcode_image = 'justify.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/align-left.svg'        WHERE bbcode_tag = 'align=left'    AND bbcode_image = 'left.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/align-center.svg'      WHERE bbcode_tag = 'align=center'  AND bbcode_image = 'center.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/align-right.svg'       WHERE bbcode_tag = 'align=right'   AND bbcode_image = 'right.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/terminal.svg'          WHERE bbcode_tag = 'pre'           AND bbcode_image = 'preformat.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/indent.svg'            WHERE bbcode_tag = 'tab='          AND bbcode_image = 'tab.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/right-long.svg'        WHERE bbcode_tag = 'dir=ltr'       AND bbcode_image = 'ltr.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/left-long.svg'         WHERE bbcode_tag = 'dir=rtl'       AND bbcode_image = 'rtl.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/up-long.svg'           WHERE bbcode_tag = 'marq=up'       AND bbcode_image = 'marqu.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/down-long.svg'         WHERE bbcode_tag = 'marq=down'     AND bbcode_image = 'marqd.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/left-long.svg'         WHERE bbcode_tag = 'marq=left'     AND bbcode_image = 'marql.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/right-long.svg'        WHERE bbcode_tag = 'marq=right'    AND bbcode_image = 'marqr.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/eye-slash.svg'         WHERE bbcode_tag = 'spoil'         AND bbcode_image = 'spoil.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/lock.svg'              WHERE bbcode_tag = 'hidden'        AND bbcode_image = 'hidden.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/shield-halved.svg'     WHERE bbcode_tag = 'mod='          AND bbcode_image = 'moderator.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/comment.svg'           WHERE bbcode_tag = 'offtopic'      AND bbcode_image = 'offtopic.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/circle-info.svg'       WHERE bbcode_tag = 'nfo'           AND bbcode_image = 'nfo.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/table.svg'             WHERE bbcode_tag = 'table='        AND bbcode_image = 'table.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/anchor.svg'            WHERE bbcode_tag = 'anchor='       AND bbcode_image = 'anchor.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/image.svg'             WHERE bbcode_tag = 'img='          AND bbcode_image = 'img.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/images.svg'            WHERE bbcode_tag = 'thumbnail'     AND bbcode_image = 'thumb.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/globe.svg'             WHERE bbcode_tag = 'web'           AND bbcode_image = 'web.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/hand-pointer.svg'      WHERE bbcode_tag = 'click'         AND bbcode_image = 'click.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/magnifying-glass.svg'  WHERE bbcode_tag = 'search'        AND bbcode_image = 'search.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/film.svg'              WHERE bbcode_tag = 'BBvideo'       AND bbcode_image = 'bbvideo.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/video.svg'             WHERE bbcode_tag = 'video'         AND bbcode_image = 'video.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/volume-high.svg'       WHERE bbcode_tag = 'stream'        AND bbcode_image = 'sound.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/film.svg'              WHERE bbcode_tag = 'quicktime'     AND bbcode_image = 'quicktime.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/link.svg'              WHERE bbcode_tag = 'url='          AND bbcode_image = 'emule.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/envelope.svg'          WHERE bbcode_tag = 'email'         AND bbcode_image = 'email.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/link.svg'              WHERE bbcode_tag = 'url'           AND bbcode_image = 'url.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/code.svg'              WHERE bbcode_tag = 'code'          AND bbcode_image = 'code.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/quote-right.svg'       WHERE bbcode_tag = 'quote'         AND bbcode_image = 'quote.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/brands/youtube.svg'          WHERE bbcode_tag = 'youtube'       AND bbcode_image = 'youtube.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/brands/dailymotion.svg'      WHERE bbcode_tag = 'dm'            AND bbcode_image = 'dailymotion.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/underline.svg'         WHERE bbcode_tag = 'u'             AND bbcode_image = 'under.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/italic.svg'            WHERE bbcode_tag = 'i'             AND bbcode_image = 'italic.gif';
UPDATE phpbb_bbcodes SET bbcode_image = '../../../assets/svgs/solid/bold.svg'              WHERE bbcode_tag = 'b'             AND bbcode_image = 'bold.gif';

-- ---------------------------------------------------------------------------
-- 2) Remove dead / obsolete service bbcodes entirely
-- ---------------------------------------------------------------------------
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'rapidshare' AND bbcode_image = 'rapidshare.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'testlink'   AND bbcode_image = 'testlink.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'scrippet'   AND bbcode_image = 'scrippet.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'flash'      AND bbcode_image = 'flash.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'flv'        AND bbcode_image = 'flashflv.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'ram'        AND bbcode_image = 'ram.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'veoh'       AND bbcode_image = 'veoh.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'collegehumor' AND bbcode_image = 'collegehumor.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'gamespot'   AND bbcode_image = 'gamespot.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'ignvideo'   AND bbcode_image = 'ign.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'liveleak'   AND bbcode_image = 'liveleak.gif';
DELETE FROM phpbb_bbcodes WHERE bbcode_tag = 'imgshack'   AND bbcode_image = 'imgshack.gif';
