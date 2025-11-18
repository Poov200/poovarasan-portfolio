<!doctype html>
<html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Poovarasan S - Web Developer Portfolio</title>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  <script src="/_sdk/element_sdk.js"></script>
  <style>
    body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #4A90E2 0%, #9B59B6 50%, #4A90E2 100%);
      background-size: 400% 400%;
      min-height: 100%;
      overflow-x: hidden;
      position: relative;
      animation: gradientAnimation 15s ease infinite;
    }

    @keyframes gradientAnimation {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        radial-gradient(circle at 20% 30%, rgba(74, 144, 226, 0.4) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(155, 89, 182, 0.4) 0%, transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(74, 144, 226, 0.3) 0%, transparent 50%);
      pointer-events: none;
      animation: floatingBubbles 20s ease-in-out infinite;
    }

    @keyframes floatingBubbles {
      0%, 100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
      }
      25% {
        opacity: 0.8;
        transform: scale(1.2) rotate(90deg);
      }
      50% {
        opacity: 0.9;
        transform: scale(0.9) rotate(180deg);
      }
      75% {
        opacity: 0.7;
        transform: scale(1.3) rotate(270deg);
      }
    }

    body::after {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        repeating-linear-gradient(90deg, transparent, transparent 2px, rgba(255, 255, 255, 0.03) 2px, rgba(255, 255, 255, 0.03) 4px),
        repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(255, 255, 255, 0.03) 2px, rgba(255, 255, 255, 0.03) 4px);
      pointer-events: none;
      animation: gridMove 30s linear infinite;
    }

    @keyframes gridMove {
      0% { transform: translate(0, 0); }
      100% { transform: translate(50px, 50px); }
    }

    * {
      box-sizing: border-box;
    }

    .container {
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
      padding: 40px 20px;
      position: relative;
      z-index: 1;
    }

    .hero-section {
      text-align: center;
      padding: 60px 20px;
      margin-bottom: 40px;
      animation: fadeInDown 1s ease-out, float 6s ease-in-out infinite;
      position: relative;
    }

    @keyframes fadeInDown {
      0% {
        opacity: 0;
        transform: translateY(-50px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-20px);
      }
    }

    .hero-name {
      font-size: 48px;
      font-weight: 800;
      background: linear-gradient(45deg, #FFFFFF, #4A90E2, #9B59B6, #FFFFFF);
      background-size: 300% 300%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0 0 15px 0;
      letter-spacing: -1px;
      animation: rainbowText 5s ease infinite, textGlow 2s ease-in-out infinite;
      filter: drop-shadow(0 0 30px rgba(255, 255, 255, 0.5));
    }

    @keyframes rainbowText {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    @keyframes textGlow {
      0%, 100% {
        filter: drop-shadow(0 0 30px rgba(255, 255, 255, 0.5)) brightness(1);
      }
      50% {
        filter: drop-shadow(0 0 50px rgba(74, 144, 226, 0.8)) brightness(1.2);
      }
    }

    @media (min-width: 768px) {
      .hero-name {
        font-size: 64px;
      }
    }

    .hero-title {
      font-size: 24px;
      color: #ffffff;
      margin: 0 0 30px 0;
      font-weight: 500;
      text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 30px rgba(74, 144, 226, 0.4);
      animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% {
        transform: scale(1);
        opacity: 1;
      }
      50% {
        transform: scale(1.05);
        opacity: 0.9;
      }
    }

    @media (min-width: 768px) {
      .hero-title {
        font-size: 28px;
      }
    }

    .contact-pills {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 30px;
    }

    .contact-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 12px 24px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 50px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      color: #ffffff;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.4s ease;
      text-decoration: none;
      position: relative;
      overflow: hidden;
      animation: pillFloat 3s ease-in-out infinite;
    }

    @keyframes pillFloat {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-5px);
      }
    }

    .contact-pill:nth-child(1) { animation-delay: 0s; }
    .contact-pill:nth-child(2) { animation-delay: 0.2s; }
    .contact-pill:nth-child(3) { animation-delay: 0.4s; }
    .contact-pill:nth-child(4) { animation-delay: 0.6s; }

    .contact-pill::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s ease;
    }

    .contact-pill:hover::before {
      left: 100%;
    }

    .contact-pill:hover {
      background: linear-gradient(135deg, rgba(74, 144, 226, 0.5), rgba(155, 89, 182, 0.5));
      transform: translateY(-8px) scale(1.05);
      box-shadow: 0 15px 35px rgba(74, 144, 226, 0.5), 0 0 30px rgba(155, 89, 182, 0.3);
      border-color: rgba(255, 255, 255, 0.6);
    }

    .contact-pill svg {
      width: 18px;
      height: 18px;
      fill: #ffffff;
      animation: iconSpin 10s linear infinite;
    }

    @keyframes iconSpin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .contact-pill:hover svg {
      animation: iconBounce 0.6s ease;
      filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.8));
    }

    @keyframes iconBounce {
      0%, 100% { transform: scale(1) rotate(0deg); }
      50% { transform: scale(1.3) rotate(180deg); }
    }

    .card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      border: 3px solid transparent;
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)),
        linear-gradient(135deg, #4A90E2, #9B59B6, #4A90E2);
      background-origin: border-box;
      background-clip: padding-box, border-box;
      background-size: 100%, 300% 300%;
      padding: 40px;
      margin-bottom: 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2), 0 0 40px rgba(74, 144, 226, 0.3);
      transition: all 0.5s ease;
      opacity: 0;
      transform: translateY(50px) rotateX(10deg);
      position: relative;
      overflow: hidden;
      animation: borderFlow 5s ease infinite;
    }

    @keyframes borderFlow {
      0% { background-position: 0%, 0% 50%; }
      50% { background-position: 0%, 100% 50%; }
      100% { background-position: 0%, 0% 50%; }
    }

    .card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      transform: rotate(45deg);
      animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
      0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
      100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .card.visible {
      opacity: 1;
      transform: translateY(0) rotateX(0deg);
      animation: cardPulse 4s ease-in-out infinite, borderFlow 5s ease infinite;
    }

    @keyframes cardPulse {
      0%, 100% {
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2), 0 0 40px rgba(74, 144, 226, 0.3);
      }
      50% {
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.3), 0 0 60px rgba(155, 89, 182, 0.5);
      }
    }

    .card:hover {
      transform: translateY(-15px) scale(1.02);
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3), 0 0 80px rgba(74, 144, 226, 0.6), 0 0 100px rgba(155, 89, 182, 0.5);
    }

    .card-title {
      font-size: 32px;
      font-weight: 700;
      background: linear-gradient(135deg, #FFFFFF, #4A90E2, #9B59B6, #FFFFFF);
      background-size: 200% 200%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0 0 25px 0;
      filter: drop-shadow(0 2px 10px rgba(255, 255, 255, 0.3));
      animation: titleShift 4s ease infinite;
      position: relative;
      z-index: 1;
    }

    @keyframes titleShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .card-content {
      color: rgba(255, 255, 255, 0.95);
      font-size: 16px;
      line-height: 1.8;
    }

    .skills-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      margin-top: 25px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
    }

    @media (min-width: 768px) {
      .skills-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    .skill-category {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 15px;
      padding: 25px;
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateX(-150px);
    }

    .skill-category.slide-in {
      animation: slideInToCenter 0.8s ease forwards;
    }

    .skill-category:nth-child(odd) {
      transform: translateX(-150px);
    }

    .skill-category:nth-child(even) {
      transform: translateX(150px);
    }

    .skill-category:nth-child(1) { animation-delay: 0.1s; }
    .skill-category:nth-child(2) { animation-delay: 0.1s; }
    .skill-category:nth-child(3) { animation-delay: 0.3s; }
    .skill-category:nth-child(4) { animation-delay: 0.3s; }
    .skill-category:nth-child(5) { animation-delay: 0.5s; }

    @keyframes slideInToCenter {
      0% {
        opacity: 0;
      }
      100% {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .skill-category:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: scale(1.02);
    }

    .skill-category h3 {
      font-size: 20px;
      color: #ffffff;
      margin: 0 0 15px 0;
      font-weight: 600;
      text-shadow: 0 2px 10px rgba(74, 144, 226, 0.5);
    }

    .skill-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .skill-tag {
      display: inline-block;
      padding: 8px 16px;
      background: linear-gradient(135deg, rgba(74, 144, 226, 0.4), rgba(155, 89, 182, 0.4));
      border-radius: 20px;
      color: #ffffff;
      font-size: 13px;
      font-weight: 500;
      border: 2px solid rgba(255, 255, 255, 0.4);
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
      animation: skillFloat 3s ease-in-out infinite;
    }

    @keyframes skillFloat {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-3px);
      }
    }

    .skill-tag:nth-child(odd) { animation-delay: 0.1s; }
    .skill-tag:nth-child(even) { animation-delay: 0.3s; }

    .skill-tag::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      transition: left 0.6s ease;
    }

    .skill-tag:hover::before {
      left: 100%;
    }

    .skill-tag:hover {
      background: linear-gradient(135deg, rgba(74, 144, 226, 0.7), rgba(155, 89, 182, 0.7));
      transform: translateY(-5px) scale(1.15) rotate(2deg);
      box-shadow: 0 8px 25px rgba(74, 144, 226, 0.6), 0 0 20px rgba(155, 89, 182, 0.5);
      border-color: rgba(255, 255, 255, 0.8);
    }

    .experience-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 25px;
      margin-top: 25px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
    }

    @media (min-width: 768px) {
      .experience-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    .experience-card {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 15px;
      padding: 30px;
      border-left: 5px solid transparent;
      border-image: linear-gradient(180deg, #4A90E2, #9B59B6) 1;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(74, 144, 226, 0.3);
      animation: experienceGlow 4s ease-in-out infinite;
      opacity: 0;
    }

    .experience-card:nth-child(1) {
      transform: translateX(-150px);
    }

    .experience-card:nth-child(2) {
      transform: translateY(150px);
    }

    .experience-card:nth-child(3) {
      transform: translateX(150px);
    }

    .experience-card.slide-in {
      animation: slideExperienceToCenter 0.8s ease forwards, experienceGlow 4s ease-in-out infinite 0.8s;
    }

    .experience-card:nth-child(1).slide-in { animation-delay: 0.1s, 0.9s; }
    .experience-card:nth-child(2).slide-in { animation-delay: 0.1s, 0.9s; }
    .experience-card:nth-child(3).slide-in { animation-delay: 0.1s, 0.9s; }

    @keyframes slideExperienceToCenter {
      0% {
        opacity: 0;
      }
      100% {
        opacity: 1;
        transform: translateX(0) translateY(0);
      }
    }

    @keyframes experienceGlow {
      0%, 100% {
        box-shadow: 0 5px 20px rgba(74, 144, 226, 0.3);
      }
      50% {
        box-shadow: 0 8px 30px rgba(155, 89, 182, 0.5);
      }
    }

    .experience-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      transition: left 0.6s ease;
    }

    .experience-card:hover::before {
      left: 100%;
    }

    .experience-card:hover {
      background: rgba(255, 255, 255, 0.18);
      transform: translateY(-10px) scale(1.02);
      border-image: linear-gradient(180deg, #9B59B6, #4A90E2) 1;
      box-shadow: 0 10px 40px rgba(74, 144, 226, 0.5), 0 0 30px rgba(155, 89, 182, 0.4);
    }

    .experience-period {
      display: inline-block;
      padding: 8px 16px;
      background: linear-gradient(135deg, rgba(74, 144, 226, 0.5), rgba(155, 89, 182, 0.5));
      border-radius: 25px;
      color: #ffffff;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 15px;
      text-transform: uppercase;
      letter-spacing: 1px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.4);
      animation: periodPulse 2s ease-in-out infinite;
    }

    @keyframes periodPulse {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
    }

    .experience-title {
      font-size: 22px;
      color: #ffffff;
      margin: 0 0 8px 0;
      font-weight: 600;
      text-shadow: 0 2px 10px rgba(74, 144, 226, 0.4);
    }

    .experience-company {
      font-size: 16px;
      color: rgba(255, 255, 255, 0.85);
      margin: 0 0 15px 0;
      font-weight: 500;
    }

    .experience-description {
      font-size: 15px;
      color: rgba(255, 255, 255, 0.9);
      line-height: 1.7;
    }

    .project-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 25px;
      margin-top: 25px;
    }

    @media (min-width: 768px) {
      .project-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    .project-card {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 15px;
      padding: 30px;
      border: 3px solid transparent;
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.08)),
        linear-gradient(135deg, #4A90E2, #9B59B6, #4A90E2);
      background-origin: border-box;
      background-clip: padding-box, border-box;
      background-size: 100%, 300% 300%;
      transition: all 0.5s ease;
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(74, 144, 226, 0.3);
      animation: projectFloat 5s ease-in-out infinite, projectBorder 5s ease infinite;
    }

    @keyframes projectFloat {
      0%, 100% {
        transform: translateY(0px);
        box-shadow: 0 8px 30px rgba(74, 144, 226, 0.3);
      }
      50% {
        transform: translateY(-8px);
        box-shadow: 0 15px 45px rgba(155, 89, 182, 0.5);
      }
    }

    @keyframes projectBorder {
      0% { background-position: 0%, 0% 50%; }
      50% { background-position: 0%, 100% 50%; }
      100% { background-position: 0%, 0% 50%; }
    }

    .project-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
      animation: rotate 10s linear infinite;
    }

    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .project-card:hover {
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.18)),
        linear-gradient(135deg, #4A90E2, #9B59B6, #4A90E2);
      transform: translateY(-15px) scale(1.03) rotateY(5deg);
      box-shadow: 0 20px 60px rgba(74, 144, 226, 0.6), 0 0 50px rgba(155, 89, 182, 0.5);
    }

    .project-name {
      font-size: 20px;
      background: linear-gradient(135deg, #FFFFFF, #4A90E2, #9B59B6, #FFFFFF);
      background-size: 200% 200%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0 0 15px 0;
      font-weight: 600;
      animation: nameShine 3s ease-in-out infinite;
      position: relative;
      z-index: 1;
    }

    @keyframes nameShine {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .project-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(135deg, rgba(74, 144, 226, 0.4), rgba(155, 89, 182, 0.4));
      color: #ffffff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 15px;
      padding: 8px 16px;
      border-radius: 20px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      transition: all 0.4s ease;
      position: relative;
      z-index: 1;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
    }

    .project-link:hover {
      background: linear-gradient(135deg, rgba(74, 144, 226, 0.7), rgba(155, 89, 182, 0.7));
      transform: translateX(10px) scale(1.05);
      box-shadow: 0 6px 25px rgba(74, 144, 226, 0.6), 0 0 20px rgba(155, 89, 182, 0.5);
      border-color: rgba(255, 255, 255, 0.6);
    }

    .project-description {
      color: rgba(255, 255, 255, 0.9);
      font-size: 14px;
      line-height: 1.7;
      margin-bottom: 15px;
      flex-grow: 1;
    }

    .project-features {
      list-style: none;
      padding: 0;
      margin: 15px 0 0 0;
    }

    .project-features li {
      padding: 8px 0 8px 25px;
      position: relative;
      color: rgba(255, 255, 255, 0.85);
      font-size: 13px;
      line-height: 1.6;
    }

    .project-features li:before {
      content: "→";
      position: absolute;
      left: 0;
      color: #4A90E2;
      font-weight: bold;
      text-shadow: 0 0 10px rgba(74, 144, 226, 0.6);
    }

    .languages-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      margin-top: 25px;
    }

    @media (min-width: 768px) {
      .languages-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    .language-card {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 15px;
      padding: 40px 30px;
      text-align: center;
      border: 3px solid transparent;
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.08)),
        linear-gradient(135deg, #4A90E2, #9B59B6, #4A90E2);
      background-origin: border-box;
      background-clip: padding-box, border-box;
      background-size: 100%, 300% 300%;
      transition: all 0.5s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(74, 144, 226, 0.3);
      animation: languageGlow 4s ease-in-out infinite, langBorder 5s ease infinite;
    }

    @keyframes languageGlow {
      0%, 100% {
        box-shadow: 0 8px 30px rgba(74, 144, 226, 0.3);
      }
      50% {
        box-shadow: 0 12px 45px rgba(155, 89, 182, 0.6);
      }
    }

    @keyframes langBorder {
      0% { background-position: 0%, 0% 50%; }
      50% { background-position: 0%, 100% 50%; }
      100% { background-position: 0%, 0% 50%; }
    }

    .language-card::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
      transform: translate(-50%, -50%);
      transition: width 0.6s ease, height 0.6s ease;
    }

    .language-card:hover::before {
      width: 300px;
      height: 300px;
    }

    .language-card:hover {
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.18)),
        linear-gradient(135deg, #4A90E2, #9B59B6, #4A90E2);
      transform: scale(1.1) rotateZ(5deg);
      box-shadow: 0 20px 60px rgba(74, 144, 226, 0.7), 0 0 50px rgba(155, 89, 182, 0.6);
    }

    .language-card h3 {
      font-size: 28px;
      background: linear-gradient(135deg, #FFFFFF, #4A90E2, #9B59B6, #FFFFFF);
      background-size: 200% 200%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0 0 10px 0;
      font-weight: 700;
      animation: langTitleShine 3s ease-in-out infinite;
      position: relative;
      z-index: 1;
      filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
    }

    @keyframes langTitleShine {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .language-card p {
      font-size: 16px;
      color: #ffffff;
      margin: 0;
      position: relative;
      z-index: 1;
      text-shadow: 0 2px 10px rgba(74, 144, 226, 0.4);
      font-weight: 500;
    }

    @media (max-width: 768px) {
      .hero-name {
        font-size: 36px;
      }

      .hero-title {
        font-size: 20px;
      }

      .card {
        padding: 25px;
      }

      .card-title {
        font-size: 26px;
      }
    }
  </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
 </head>
 <body ng-app="portfolioApp" ng-controller="MainController">
  <div class="container">
   <section class="hero-section">
    <h1 class="hero-name">@{{config.name}}</h1>
    <p class="hero-title">@{{config.title}}</p>
    <div class="contact-pills"><a href="mailto:@{{config.email}}" class="contact-pill">
      <svg viewbox="0 0 24 24">
       <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
      </svg> @{{config.email}} </a>
     <div class="contact-pill">
      <svg viewbox="0 0 24 24">
       <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
      </svg> @{{config.phone}}
     </div><a href="https://@{{config.linkedin}}" target="_blank" rel="noopener noreferrer" class="contact-pill">
      <svg viewbox="0 0 24 24">
       <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
      </svg> LinkedIn </a>
     <div class="contact-pill">
      <svg viewbox="0 0 24 24">
       <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
      </svg> @{{config.location}}
     </div>
    </div>
   </section>
   <div class="card">
    <h2 class="card-title">Professional Summary</h2>
    <div class="card-content">
     @{{config.summary}}
    </div>
   </div>
   <div class="card">
    <h2 class="card-title">Technical Skills</h2>
    <div class="skills-grid">
     <div class="skill-category">
      <h3>Front-End</h3>
      <div class="skill-tags"><span class="skill-tag">AngularJS</span> <span class="skill-tag">Angular</span> <span class="skill-tag">HTML5</span> <span class="skill-tag">CSS3</span> <span class="skill-tag">JavaScript</span>
      </div>
     </div>
     <div class="skill-category">
      <h3>Back-End</h3>
      <div class="skill-tags"><span class="skill-tag">Laravel</span> <span class="skill-tag">PHP</span>
      </div>
     </div>
     <div class="skill-category">
      <h3>Databases</h3>
      <div class="skill-tags"><span class="skill-tag">MySQL</span>
      </div>
     </div>
     <div class="skill-category">
      <h3>Mobile Development</h3>
      <div class="skill-tags"><span class="skill-tag">Flutter</span>
      </div>
     </div>
     <div class="skill-category">
      <h3>DevOps &amp; Deployment</h3>
      <div class="skill-tags"><span class="skill-tag">Server Handling</span> <span class="skill-tag">Hosting</span> <span class="skill-tag">Google Play</span> <span class="skill-tag">API Integration</span>
      </div>
     </div>
    </div>
   </div>
   <div class="card">
    <h2 class="card-title">Professional Experience</h2>
    <div class="experience-grid">
     <div class="experience-card"><span class="experience-period">2025 - Present</span>
      <h3 class="experience-title">Web Developer</h3>
      <p class="experience-company">Tecnozard Private Limited</p>
      <p class="experience-description">Expanding my expertise in building dynamic and user-friendly web applications.</p>
     </div>
     <div class="experience-card"><span class="experience-period">2024 - 2025</span>
      <h3 class="experience-title">Front-End Developer</h3>
      <p class="experience-company">Thikse Software Solutions</p>
      <p class="experience-description">Worked on a live e-commerce project, gaining valuable experience in developing and optimizing real-world applications.</p>
     </div>
     <div class="experience-card"><span class="experience-period">2024</span>
      <h3 class="experience-title">Front-End Developer Intern</h3>
      <p class="experience-company">Thikse Software Solutions</p>
      <p class="experience-description">Gained hands-on experience in building user-friendly and responsive web applications.</p>
     </div>
    </div>
   </div>
   <div class="card">
    <h2 class="card-title">Featured Projects</h2>
    <div class="project-grid">
     <div class="project-card">
      <h3 class="project-name">Fastpikcab - Taxi Booking Platform</h3><a href="https://www.fastpikcab.com" target="_blank" rel="noopener noreferrer" class="project-link"> Visit Live Site → </a>
      <p class="project-description">Led the development of a dynamic, single-page taxi booking platform using AngularJS for the front-end and Laravel (PHP) for the back-end.</p>
      <ul class="project-features">
       <li>Built responsive and interactive UI with AngularJS</li>
       <li>Engineered secure back-end API using Laravel</li>
       <li>Developed comprehensive admin dashboard</li>
       <li>Managed full deployment with optimized server configuration</li>
      </ul>
     </div>
     <div class="project-card">
      <h3 class="project-name">Sivanarpanam - Donation Platform</h3><a href="https://www.sivanarpanam.com" target="_blank" rel="noopener noreferrer" class="project-link"> Visit Live Site → </a>
      <p class="project-description">Developed a multi-platform donation application featuring a Flutter mobile app and responsive web portal built with AngularJS and Laravel.</p>
      <ul class="project-features">
       <li>Created user-facing web application with AngularJS</li>
       <li>Designed secure admin panel for managing donations</li>
       <li>Built cross-platform mobile app using Flutter</li>
       <li>Implemented centralized API for consistent data handling</li>
      </ul>
     </div>
     <div class="project-card">
      <h3 class="project-name">Refflow AC - Corporate Website</h3><a href="https://www.refflow.com" target="_blank" rel="noopener noreferrer" class="project-link"> Visit Live Site → </a>
      <p class="project-description">Developed a dynamic single-page corporate website using AngularJS and Laravel.</p>
      <ul class="project-features">
       <li>Utilized AngularJS to build modern, fast-loading interactive front-end</li>
       <li>Implemented lightweight Laravel back-end</li>
       <li>Created effective showcase of company services</li>
      </ul>
     </div>
     <div class="project-card">
      <h3 class="project-name">Shine Organics E-Commerce Projects</h3>
      <p class="project-description">Worked on two e-commerce platforms: Shine Organic (cosmetics) and SheShine (jewelry).</p>
      <ul class="project-features">
       <li>Designed and implemented dynamic front-end functionalities</li>
       <li>Integrated MinIO object storage for efficient image handling</li>
       <li>Managed product photos and user-uploaded content</li>
      </ul>
     </div>
    </div>
   </div>
   <div class="card">
    <h2 class="card-title">Languages</h2>
    <div class="languages-grid">
     <div class="language-card">
      <h3>English</h3>
      <p>Professional Proficiency</p>
     </div>
     <div class="language-card">
      <h3>Tamil</h3>
      <p>Native Proficiency</p>
     </div>
    </div>
   </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Intersection Observer for card animations
      const cards = document.querySelectorAll('.card');

      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('visible');
            }, index * 100);
          }
        });
      }, observerOptions);

      cards.forEach(card => {
        observer.observe(card);
      });

      // Intersection Observer for skill categories
      const skillCategories = document.querySelectorAll('.skill-category');
      const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('slide-in');
          }
        });
      }, observerOptions);

      skillCategories.forEach(category => {
        skillObserver.observe(category);
      });

      // Intersection Observer for experience cards
      const experienceCards = document.querySelectorAll('.experience-card');
      const experienceObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('slide-in');
          }
        });
      }, observerOptions);

      experienceCards.forEach(card => {
        experienceObserver.observe(card);
      });
    });

    const defaultConfig = {
      name: "Poovarasan S",
      title: "Web Developer",
      phone: "+919597258671",
      email: "s.poovarasanpoov@gmail.com",
      linkedin: "www.linkedin.com/in/poovarasan0813",
      location: "Villupuram, Tamil Nadu",
      summary: "Dynamic and results-oriented Web Developer with over a year of hands-on experience in designing, developing, and deploying full-stack web and mobile applications. Proficient in AngularJS, Laravel (PHP), and Flutter, with a proven track record of building e-commerce platforms, booking systems, and donation applications from concept to completion. Skilled in API integration, payment gateway implementation, and creating comprehensive admin management dashboards."
    };

    angular.module('portfolioApp', [])
      .controller('MainController', ['$scope', function($scope) {
        $scope.config = window.elementSdk ? window.elementSdk.config : defaultConfig;
      }]);

    async function onConfigChange(config) {
      const scope = angular.element(document.body).scope();
      scope.$apply(function() {
        scope.config = config;
      });
    }

    function mapToCapabilities(config) {
      return {
        recolorables: [],
        borderables: [],
        fontEditable: undefined,
        fontSizeable: undefined
      };
    }

    function mapToEditPanelValues(config) {
      return new Map([
        ["name", config.name || defaultConfig.name],
        ["title", config.title || defaultConfig.title],
        ["phone", config.phone || defaultConfig.phone],
        ["email", config.email || defaultConfig.email],
        ["linkedin", config.linkedin || defaultConfig.linkedin],
        ["location", config.location || defaultConfig.location],
        ["summary", config.summary || defaultConfig.summary]
      ]);
    }

    if (window.elementSdk) {
      window.elementSdk.init({
        defaultConfig,
        onConfigChange,
        mapToCapabilities,
        mapToEditPanelValues
      });
    }
  </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9a05db574622937a',t:'MTc2MzQ1MjAxNS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
