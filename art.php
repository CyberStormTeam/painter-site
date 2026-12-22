<?php
function paint($s){mt_srand((int)$s*7919+13);$P=['#1f3a93','#c8352b','#e0a526','#2a7f6f','#efe7d6','#14110f','#e57a9a'];
 $o="<svg viewBox='0 0 400 500' preserveAspectRatio='xMidYMid slice' role='img' aria-label='نقاشی انتزاعی'><rect width='400' height='500' fill='".$P[mt_rand(0,6)]."'/>";
 for($i=0;$i<7;$i++)$o.="<ellipse cx='".mt_rand(0,400)."' cy='".mt_rand(0,500)."' rx='".mt_rand(40,170)."' ry='".mt_rand(20,120)."' fill='".$P[mt_rand(0,6)]."' opacity='.85' transform='rotate(".mt_rand(0,180)." 200 250)'/>";
 for($i=0;$i<5;$i++)$o.="<path d='M".mt_rand(0,400).",".mt_rand(0,500)." C".mt_rand(0,400).",".mt_rand(0,500)." ".mt_rand(0,400).",".mt_rand(0,500)." ".mt_rand(0,400).",".mt_rand(0,500)."' fill='none' stroke='".$P[mt_rand(0,6)]."' stroke-width='".mt_rand(4,16)."' stroke-linecap='round'/>";
 return $o.'</svg>';}
function thumb($w){return !empty($w['img'])?"<img src='uploads/".e($w['img'])."' alt='".e($w['title'])."' loading='lazy'>":paint($w['id']);}
