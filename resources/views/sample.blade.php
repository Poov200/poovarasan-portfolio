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
      font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      min-height: 100%;
      overflow-x: hidden;
      position: relative;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        radial-gradient(circle at 10% 20%, rgba(255, 107, 107, 0.15) 0%, transparent 40%),
        radial-gradient(circle at 90% 80%, rgba(78, 205, 196, 0.15) 0%, transparent 40%),
        radial-gradient(circle at 50% 50%, rgba(255, 159, 64, 0.1) 0%, transparent 50%);
      pointer-events: none;
      animation: pulse 10s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.1); }
    }

    * {
      box-sizing: border-box;
    }

    .container {
      max-width: 1400px;
      width: 100%;
      margin: 0 auto;
      padding: 40px 20px;
      position: relative;
      z-index: 1;
    }

    @media (min-width: 768px) {
      .container {
        padding: 60px 40px;
      }
    }

    @media (min-width: 1200px) {
      .container {
        padding: 80px 60px;
      }
    }

    .header {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(15px);
      border: 2px solid rgba(255, 159, 64, 0.3);
      border-radius: 20px;
      padding: 30px 20px;
      margin-bottom: 30px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
      text-align: center;
      animation: slideDown 0.8s ease-out;
      position: relative;
      overflow: hidden;
      transition: all 0.4s ease;
    }

    @media (min-width: 768px) {
      .header {
        padding: 45px 40px;
        margin-bottom: 40px;
        border-radius: 25px;
      }
    }

    @media (min-width: 1200px) {
      .header {
        padding: 50px 60px;
      }
    }

    .header::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 159, 64, 0.2), transparent);
      transition: left 0.6s ease;
    }

    .header:hover::before {
      left: 100%;
    }

    @keyframes slideDown {
      0% {
        transform: translateY(-100px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .header:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(255, 107, 107, 0.4);
      border-color: rgba(255, 107, 107, 0.6);
    }

    .name {
      font-size: 32px;
      font-weight: 800;
      color: #ffffff;
      margin: 0 0 12px 0;
      text-shadow: 0 5px 20px rgba(255, 107, 107, 0.6);
      animation: fadeInScale 0.8s ease-out 0.2s both;
      background: linear-gradient(135deg, #ff6b6b 0%, #ff9f40 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      transition: all 0.3s ease;
      word-wrap: break-word;
      line-height: 1.2;
    }

    @media (min-width: 480px) {
      .name {
        font-size: 40px;
        margin: 0 0 15px 0;
      }
    }

    @media (min-width: 768px) {
      .name {
        font-size: 48px;
      }
    }

    @media (min-width: 1200px) {
      .name {
        font-size: 56px;
      }
    }

    @keyframes fadeInScale {
      0% {
        transform: scale(0.8);
        opacity: 0;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .name:hover {
      transform: scale(1.05);
      text-shadow: 0 8px 25px rgba(255, 107, 107, 0.8);
    }

    .job-title {
      font-size: 18px;
      color: #4ecdc4;
      margin: 0 0 20px 0;
      font-weight: 600;
      text-shadow: 0 3px 10px rgba(78, 205, 196, 0.5);
      animation: fadeInUp 0.8s ease-out 0.4s both;
      transition: all 0.3s ease;
      word-wrap: break-word;
    }

    @media (min-width: 480px) {
      .job-title {
        font-size: 22px;
        margin: 0 0 25px 0;
      }
    }

    @media (min-width: 768px) {
      .job-title {
        font-size: 26px;
        margin: 0 0 30px 0;
      }
    }

    @media (min-width: 1200px) {
      .job-title {
        font-size: 28px;
      }
    }

    @keyframes fadeInUp {
      0% {
        transform: translateY(30px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .contact-info {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 20px;
    }

    @media (min-width: 768px) {
      .contact-info {
        gap: 20px;
        margin-top: 30px;
      }
    }

    .contact-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #ffffff;
      font-size: 13px;
      padding: 10px 16px;
      background: rgba(78, 205, 196, 0.1);
      border-radius: 20px;
      border: 2px solid rgba(78, 205, 196, 0.3);
      transition: all 0.3s ease;
      animation: popIn 0.5s ease-out both;
      max-width: 100%;
      word-break: break-word;
    }

    @media (min-width: 480px) {
      .contact-item {
        font-size: 14px;
        padding: 10px 18px;
        gap: 10px;
      }
    }

    @media (min-width: 768px) {
      .contact-item {
        font-size: 15px;
        padding: 12px 20px;
      }
    }

    .contact-item:nth-child(1) { animation-delay: 0.6s; }
    .contact-item:nth-child(2) { animation-delay: 0.7s; }
    .contact-item:nth-child(3) { animation-delay: 0.8s; }
    .contact-item:nth-child(4) { animation-delay: 0.9s; }

    @keyframes popIn {
      0% {
        transform: scale(0);
        opacity: 0;
      }
      70% {
        transform: scale(1.1);
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .contact-item:hover {
      transform: translateY(-3px);
      background: rgba(78, 205, 196, 0.2);
      border-color: #4ecdc4;
      box-shadow: 0 8px 20px rgba(78, 205, 196, 0.4);
    }

    .contact-item svg {
      width: 22px;
      height: 22px;
      fill: #4ecdc4;
      transition: transform 0.3s ease;
    }

    .contact-item:hover svg {
      transform: scale(1.2) rotate(10deg);
    }

    .contact-item a {
      color: #ffffff;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .contact-item a:hover {
      color: #ff9f40;
    }

    .section {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(15px);
      border: 2px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      padding: 25px 20px;
      margin-bottom: 25px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
      transition: all 0.4s ease;
      animation: fadeInSlide 0.7s ease-out both;
      position: relative;
    }

    @media (min-width: 768px) {
      .section {
        padding: 35px 30px;
        margin-bottom: 35px;
        border-radius: 20px;
      }
    }

    @media (min-width: 1200px) {
      .section {
        padding: 45px 40px;
        margin-bottom: 40px;
      }
    }

    .section:nth-child(2) { animation-delay: 0.2s; }
    .section:nth-child(3) { animation-delay: 0.3s; }
    .section:nth-child(4) { animation-delay: 0.4s; }
    .section:nth-child(5) { animation-delay: 0.5s; }

    @keyframes fadeInSlide {
      0% {
        transform: translateY(50px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .section:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 50px rgba(255, 107, 107, 0.3);
      border-color: rgba(255, 159, 64, 0.5);
    }

    .section-title {
      font-size: 24px;
      font-weight: 800;
      color: #ffffff;
      margin: 0 0 20px 0;
      padding-bottom: 12px;
      border-bottom: 3px solid transparent;
      background: linear-gradient(90deg, #ff6b6b 0%, #ff9f40 50%, #4ecdc4 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      position: relative;
      transition: all 0.3s ease;
      word-wrap: break-word;
    }

    @media (min-width: 480px) {
      .section-title {
        font-size: 28px;
      }
    }

    @media (min-width: 768px) {
      .section-title {
        font-size: 32px;
        margin: 0 0 25px 0;
        padding-bottom: 15px;
      }
    }

    @media (min-width: 1200px) {
      .section-title {
        font-size: 36px;
      }
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: linear-gradient(90deg, #ff6b6b 0%, #ff9f40 50%, #4ecdc4 100%);
      transform: scaleX(0.3);
      transform-origin: left;
      transition: transform 0.4s ease;
    }

    .section:hover .section-title::after {
      transform: scaleX(1);
    }

    .summary-text {
      font-size: 17px;
      line-height: 1.9;
      color: rgba(255, 255, 255, 0.9);
    }

    .experience-timeline {
      position: relative;
      margin-top: 30px;
      padding: 20px 0;
    }

    @media (min-width: 768px) {
      .experience-timeline {
        margin-top: 40px;
        padding: 30px 0;
      }
    }

    @media (min-width: 1024px) {
      .experience-timeline {
        margin-top: 50px;
        padding: 40px 0;
      }
    }

    .experience-timeline::before {
      content: '';
      position: absolute;
      left: 20px;
      top: 0;
      bottom: 0;
      width: 3px;
      background: linear-gradient(180deg, #ff6b6b 0%, #ff9f40 25%, #4ecdc4 50%, #ff9f40 75%, #ff6b6b 100%);
      box-shadow: 0 0 15px rgba(255, 159, 64, 0.5);
      animation: timelineGlow 4s ease-in-out infinite;
    }

    @media (min-width: 1024px) {
      .experience-timeline::before {
        left: 50%;
        transform: translateX(-50%);
      }
    }

    @keyframes timelineGlow {
      0%, 100% {
        box-shadow: 0 0 15px rgba(255, 159, 64, 0.5);
        opacity: 1;
      }
      50% {
        box-shadow: 0 0 25px rgba(78, 205, 196, 0.7);
        opacity: 0.8;
      }
    }

    .experience-item {
      position: relative;
      width: calc(100% - 60px);
      margin-left: 60px;
      margin-right: 0;
      margin-bottom: 40px;
      padding: 20px;
      background: rgba(255, 159, 64, 0.08);
      border-radius: 15px;
      border: 2px solid rgba(255, 159, 64, 0.3);
      transition: all 0.4s ease;
      cursor: pointer;
      opacity: 0;
    }

    @media (min-width: 768px) {
      .experience-item {
        padding: 25px 30px;
        margin-bottom: 60px;
      }
    }

    @media (min-width: 1024px) {
      .experience-item {
        width: 45%;
        margin-left: 0;
        padding: 30px 35px;
        margin-bottom: 80px;
      }
    }

    .experience-item.scroll-animate-left {
      animation: bounceInLeft 0.7s ease-out forwards;
    }

    .experience-item.scroll-animate-right {
      animation: bounceInRight 0.7s ease-out forwards;
    }

    .experience-item.scroll-out-left {
      animation: fadeOutLeft 0.5s ease-out forwards;
    }

    .experience-item.scroll-out-right {
      animation: fadeOutRight 0.5s ease-out forwards;
    }

    @keyframes bounceInLeft {
      0% {
        transform: translateX(-200px) rotate(-10deg);
        opacity: 0;
      }
      60% {
        transform: translateX(20px) rotate(3deg);
        opacity: 1;
      }
      100% {
        transform: translateX(0) rotate(0);
        opacity: 1;
      }
    }

    @keyframes bounceInRight {
      0% {
        transform: translateX(200px) rotate(10deg);
        opacity: 0;
      }
      60% {
        transform: translateX(-20px) rotate(-3deg);
        opacity: 1;
      }
      100% {
        transform: translateX(0) rotate(0);
        opacity: 1;
      }
    }

    @keyframes fadeOutLeft {
      0% {
        transform: translateX(0);
        opacity: 1;
      }
      100% {
        transform: translateX(-100px);
        opacity: 0;
      }
    }

    @keyframes fadeOutRight {
      0% {
        transform: translateX(0);
        opacity: 1;
      }
      100% {
        transform: translateX(100px);
        opacity: 0;
      }
    }

    @media (min-width: 1024px) {
      .experience-item:nth-child(odd) {
        margin-left: 0;
        margin-right: auto;
      }

      .experience-item:nth-child(even) {
        margin-left: auto;
        margin-right: 0;
      }
    }

    .experience-item::before {
      content: '';
      position: absolute;
      top: 30px;
      left: -51px;
      width: 16px;
      height: 16px;
      background: #4ecdc4;
      border: 3px solid #1a1a2e;
      border-radius: 50%;
      box-shadow: 0 0 15px rgba(78, 205, 196, 0.7);
      transition: all 0.3s ease;
      z-index: 10;
    }

    @media (min-width: 768px) {
      .experience-item::before {
        top: 35px;
        width: 18px;
        height: 18px;
      }
    }

    @media (min-width: 1024px) {
      .experience-item::before {
        top: 40px;
        left: auto;
      }

      .experience-item:nth-child(odd)::before {
        right: -61px;
      }

      .experience-item:nth-child(even)::before {
        left: -61px;
      }
    }

    .experience-item::after {
      content: '';
      position: absolute;
      top: 37px;
      left: -32px;
      width: 30px;
      height: 2px;
      background: linear-gradient(90deg, #ff9f40, #4ecdc4);
      transition: all 0.3s ease;
    }

    @media (min-width: 768px) {
      .experience-item::after {
        top: 42px;
        width: 35px;
      }
    }

    @media (min-width: 1024px) {
      .experience-item::after {
        top: 47px;
        width: 40px;
        left: auto;
      }

      .experience-item:nth-child(odd)::after {
        right: -42px;
      }

      .experience-item:nth-child(even)::after {
        left: -42px;
      }
    }

    .experience-item:hover::before {
      transform: scale(1.4);
      background: #ff6b6b;
      box-shadow: 0 0 20px rgba(255, 107, 107, 0.9);
    }

    .experience-item:hover::after {
      width: 40px;
      box-shadow: 0 0 10px rgba(255, 159, 64, 0.5);
    }

    @media (min-width: 1024px) {
      .experience-item:hover::after {
        width: 50px;
      }

      .experience-item:nth-child(odd):hover::after {
        right: -52px;
      }

      .experience-item:nth-child(even):hover::after {
        left: -52px;
      }
    }

    .experience-item:hover {
      transform: scale(1.03) translateY(-8px);
      background: rgba(255, 159, 64, 0.15);
      border-color: #ff9f40;
      box-shadow: 0 15px 40px rgba(255, 107, 107, 0.4);
    }

    .experience-period {
      display: inline-block;
      padding: 6px 16px;
      background: rgba(78, 205, 196, 0.2);
      border: 1px solid rgba(78, 205, 196, 0.4);
      border-radius: 15px;
      color: #4ecdc4;
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 15px;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    .experience-item:hover .experience-period {
      background: rgba(78, 205, 196, 0.3);
      transform: scale(1.05);
      box-shadow: 0 3px 10px rgba(78, 205, 196, 0.4);
    }

    .experience-content {
      margin-top: 10px;
    }

    .experience-title {
      font-size: 22px;
      font-weight: 700;
      color: #ff9f40;
      margin: 0 0 8px 0;
      text-shadow: 0 2px 8px rgba(255, 159, 64, 0.4);
      transition: all 0.3s ease;
    }

    .experience-item:hover .experience-title {
      color: #ff6b6b;
      transform: translateX(8px);
      text-shadow: 0 3px 12px rgba(255, 107, 107, 0.6);
    }

    .experience-company {
      font-size: 16px;
      color: #4ecdc4;
      font-weight: 600;
      margin: 0 0 12px 0;
      transition: all 0.3s ease;
    }

    .experience-item:hover .experience-company {
      color: #ff9f40;
      transform: translateX(8px);
    }

    .experience-description {
      font-size: 15px;
      color: rgba(255, 255, 255, 0.85);
      line-height: 1.7;
      margin: 0;
      transition: all 0.3s ease;
    }

    .experience-item:hover .experience-description {
      color: rgba(255, 255, 255, 0.95);
      transform: translateX(8px);
    }

    .skills-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 16px;
      margin-top: 20px;
    }

    @media (min-width: 640px) {
      .skills-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
      }
    }

    @media (min-width: 1024px) {
      .skills-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-top: 25px;
      }
    }

    .skill-category {
      background: rgba(78, 205, 196, 0.08);
      padding: 20px;
      border-radius: 15px;
      border: 2px solid rgba(78, 205, 196, 0.3);
      transition: all 0.4s ease;
      cursor: pointer;
      animation: slideUpFade 0.6s ease-out both;
      position: relative;
      overflow: hidden;
    }

    @media (min-width: 768px) {
      .skill-category {
        padding: 25px;
      }
    }

    .skill-category::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 159, 64, 0.2), transparent);
      transition: left 0.5s ease;
    }

    .skill-category:hover::before {
      left: 100%;
    }

    .skill-category:nth-child(1) { animation-delay: 0.1s; }
    .skill-category:nth-child(2) { animation-delay: 0.2s; }
    .skill-category:nth-child(3) { animation-delay: 0.3s; }
    .skill-category:nth-child(4) { animation-delay: 0.4s; }
    .skill-category:nth-child(5) { animation-delay: 0.5s; }

    @keyframes slideUpFade {
      0% {
        transform: translateY(40px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .skill-category:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(255, 107, 107, 0.3);
      border-color: #ff9f40;
      background: rgba(78, 205, 196, 0.15);
    }

    .skill-category h3 {
      font-size: 20px;
      color: #ff9f40;
      margin: 0 0 15px 0;
      font-weight: 700;
      transition: all 0.3s ease;
      text-shadow: 0 2px 8px rgba(255, 159, 64, 0.4);
    }

    .skill-category:hover h3 {
      transform: scale(1.05);
      color: #ff6b6b;
      text-shadow: 0 3px 12px rgba(255, 107, 107, 0.6);
    }

    .skill-category p {
      font-size: 15px;
      color: rgba(255, 255, 255, 0.85);
      margin: 0;
      line-height: 1.7;
    }

    .project-card {
      background: rgba(255, 107, 107, 0.08);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 20px;
      transition: all 0.4s ease;
      border: 2px solid rgba(255, 107, 107, 0.3);
      cursor: pointer;
      animation: flipInCard 0.8s ease-out both;
      position: relative;
    }

    @media (min-width: 768px) {
      .project-card {
        padding: 28px;
        margin-bottom: 25px;
      }
    }

    @media (min-width: 1024px) {
      .project-card {
        padding: 35px;
      }
    }

    .project-card:nth-child(1) { animation-delay: 0.2s; }
    .project-card:nth-child(2) { animation-delay: 0.3s; }
    .project-card:nth-child(3) { animation-delay: 0.4s; }
    .project-card:nth-child(4) { animation-delay: 0.5s; }

    @keyframes flipInCard {
      0% {
        transform: perspective(1000px) rotateX(-90deg);
        opacity: 0;
      }
      100% {
        transform: perspective(1000px) rotateX(0);
        opacity: 1;
      }
    }

    .project-card:hover {
      transform: translateY(-12px);
      box-shadow: 0 20px 45px rgba(255, 107, 107, 0.4);
      border-color: #ff6b6b;
      background: rgba(255, 107, 107, 0.15);
    }

    .project-name {
      font-size: 20px;
      font-weight: 700;
      color: #ff9f40;
      margin: 0 0 12px 0;
      transition: all 0.3s ease;
      text-shadow: 0 2px 8px rgba(255, 159, 64, 0.4);
      word-wrap: break-word;
      line-height: 1.3;
    }

    @media (min-width: 768px) {
      .project-name {
        font-size: 24px;
      }
    }

    @media (min-width: 1024px) {
      .project-name {
        font-size: 26px;
      }
    }

    .project-card:hover .project-name {
      color: #ff6b6b;
      transform: translateX(8px);
      text-shadow: 0 3px 12px rgba(255, 107, 107, 0.6);
    }

    .project-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #4ecdc4;
      text-decoration: none;
      font-size: 15px;
      margin-bottom: 18px;
      padding: 8px 16px;
      background: rgba(78, 205, 196, 0.1);
      border-radius: 15px;
      border: 1px solid rgba(78, 205, 196, 0.3);
      transition: all 0.3s ease;
      font-weight: 600;
    }

    .project-link:hover {
      background: rgba(78, 205, 196, 0.2);
      transform: translateX(8px) scale(1.05);
      box-shadow: 0 5px 15px rgba(78, 205, 196, 0.4);
    }

    .project-description {
      color: rgba(255, 255, 255, 0.9);
      line-height: 1.8;
      margin: 15px 0;
      font-size: 15px;
    }

    .project-features {
      list-style: none;
      padding: 0;
      margin: 20px 0 0 0;
    }

    .project-features li {
      padding: 10px 0;
      padding-left: 30px;
      position: relative;
      color: rgba(255, 255, 255, 0.85);
      font-size: 14px;
      transition: all 0.3s ease;
      animation: slideInRight 0.5s ease-out both;
    }

    .project-features li:nth-child(1) { animation-delay: 0.1s; }
    .project-features li:nth-child(2) { animation-delay: 0.2s; }
    .project-features li:nth-child(3) { animation-delay: 0.3s; }
    .project-features li:nth-child(4) { animation-delay: 0.4s; }

    @keyframes slideInRight {
      0% {
        transform: translateX(30px);
        opacity: 0;
      }
      100% {
        transform: translateX(0);
        opacity: 1;
      }
    }

    .project-card:hover .project-features li {
      transform: translateX(8px);
      color: #ffffff;
    }

    .project-features li:before {
      content: "▶";
      position: absolute;
      left: 0;
      color: #4ecdc4;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    .project-features li:hover:before {
      transform: translateX(5px) scale(1.2);
      color: #ff9f40;
    }

    .languages {
      display: flex;
      gap: 35px;
      flex-wrap: wrap;
    }

    .language-item {
      flex: 1;
      min-width: 220px;
      padding: 30px;
      background: rgba(255, 159, 64, 0.1);
      border-radius: 15px;
      text-align: center;
      border: 2px solid rgba(255, 159, 64, 0.3);
      transition: all 0.4s ease;
      cursor: pointer;
      animation: zoomIn 0.7s ease-out both;
    }

    .language-item:nth-child(1) { animation-delay: 0.2s; }
    .language-item:nth-child(2) { animation-delay: 0.3s; }

    @keyframes zoomIn {
      0% {
        transform: scale(0);
        opacity: 0;
      }
      50% {
        transform: scale(1.1);
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .language-item:hover {
      transform: translateY(-15px) scale(1.08);
      box-shadow: 0 20px 45px rgba(255, 159, 64, 0.4);
      background: rgba(255, 159, 64, 0.2);
      border-color: #ff9f40;
    }

    .language-item h3 {
      font-size: 24px;
      color: #ff6b6b;
      margin: 0 0 10px 0;
      font-weight: 700;
      text-shadow: 0 2px 8px rgba(255, 107, 107, 0.5);
      transition: all 0.3s ease;
    }

    .language-item:hover h3 {
      color: #ff9f40;
      transform: scale(1.1);
      text-shadow: 0 3px 12px rgba(255, 159, 64, 0.7);
    }

    .language-item p {
      font-size: 16px;
      color: #4ecdc4;
      margin: 0;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .language-item:hover p {
      color: #ff9f40;
      transform: scale(1.05);
    }

    @media (max-width: 768px) {
      .container {
        padding: 30px 15px;
      }

      .header, .section {
        padding: 30px;
      }

      .name {
        font-size: 36px;
      }

      .job-title {
        font-size: 20px;
      }

      .contact-info {
        flex-direction: column;
        align-items: center;
      }

      .section-title {
        font-size: 28px;
      }

      .experience-timeline::before {
        left: 20px;
      }

      .experience-item {
        width: calc(100% - 60px);
        margin-left: 60px !important;
        margin-right: 0 !important;
      }

      .experience-item::before {
        left: -51px !important;
        right: auto !important;
      }

      .experience-item::after {
        left: -31px !important;
        right: auto !important;
        width: 30px;
      }

      .experience-item:hover::after {
        width: 40px;
        left: -41px !important;
      }
    }
  </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
 </head>
 <body ng-app="portfolioApp" ng-controller="MainController">
  <div class="container">
   <header class="header">
    <h1 class="name">@{{config.name}}</h1>
    <p class="job-title">@{{config.title}}</p>
    <div class="contact-info">
     <div class="contact-item">
      <svg viewbox="0 0 24 24">
       <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
      </svg><a href="mailto:@{{config.email}}">@{{config.email}}</a>
     </div>
     <div class="contact-item">
      <svg viewbox="0 0 24 24">
       <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
      </svg><span>@{{config.phone}}</span>
     </div>
     <div class="contact-item">
      <svg viewbox="0 0 24 24">
       <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
      </svg><a href="https://@{{config.linkedin}}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
     </div>
     <div class="contact-item">
      <svg viewbox="0 0 24 24">
       <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
      </svg><span>@{{config.location}}</span>
     </div>
    </div>
   </header>
   <section class="section">
    <h2 class="section-title">Professional Summary</h2>
    <p class="summary-text">@{{config.summary}}</p>
   </section>
   <section class="section">
    <h2 class="section-title">Technical Skills</h2>
    <div class="skills-grid">
     <div class="skill-category">
      <h3>Front-End</h3>
      <p>AngularJS, Angular Framework, HTML5, CSS3, JavaScript</p>
     </div>
     <div class="skill-category">
      <h3>Back-End</h3>
      <p>Laravel, PHP</p>
     </div>
     <div class="skill-category">
      <h3>Databases</h3>
      <p>MySQL</p>
     </div>
     <div class="skill-category">
      <h3>Mobile Development</h3>
      <p>Flutter</p>
     </div>
     <div class="skill-category">
      <h3>DevOps &amp; Deployment</h3>
      <p>Server Handling &amp; Hosting, Google Play Console, Android App Deployment, API Integration</p>
     </div>
    </div>
   </section>
   <section class="section">
    <h2 class="section-title">Professional Experience</h2>
    <div class="experience-timeline">
     <div class="experience-item">
      <div class="experience-period">
       2025 - Present
      </div>
      <div class="experience-content">
       <h3 class="experience-title">Web Developer</h3>
       <p class="experience-company">Tecnozard Private Limited</p>
       <p class="experience-description">Expanding my expertise in building dynamic and user-friendly web applications.</p>
      </div>
     </div>
     <div class="experience-item">
      <div class="experience-period">
       2024 - 2025
      </div>
      <div class="experience-content">
       <h3 class="experience-title">Front-End Developer</h3>
       <p class="experience-company">Thikse Software Solutions</p>
       <p class="experience-description">Worked on a live e-commerce project, gaining valuable experience in developing and optimizing real-world applications.</p>
      </div>
     </div>
     <div class="experience-item">
      <div class="experience-period">
       2024
      </div>
      <div class="experience-content">
       <h3 class="experience-title">Front-End Developer Intern</h3>
       <p class="experience-company">Thikse Software Solutions</p>
       <p class="experience-description">Gained hands-on experience in building user-friendly and responsive web applications.</p>
      </div>
     </div>
    </div>
   </section>
   <section class="section">
    <h2 class="section-title">Featured Projects</h2>
    <div class="project-card">
     <h3 class="project-name">Fastpikcab - Taxi Booking Platform</h3><a href="https://www.fastpikcab.com" target="_blank" rel="noopener noreferrer" class="project-link"> 🌐 Visit Live Site </a>
     <p class="project-description">Led the development of a dynamic, single-page taxi booking platform using AngularJS for the front-end and Laravel (PHP) for the back-end.</p>
     <ul class="project-features">
      <li>Built responsive and interactive UI with AngularJS for seamless booking experience</li>
      <li>Engineered secure back-end API using Laravel for authentication and real-time GPS data</li>
      <li>Developed comprehensive admin dashboard for booking management and driver tracking</li>
      <li>Managed full deployment with optimized server configuration</li>
     </ul>
    </div>
    <div class="project-card">
     <h3 class="project-name">Sivanarpanam - Donation Platform</h3><a href="https://www.sivanarpanam.com" target="_blank" rel="noopener noreferrer" class="project-link"> 🌐 Visit Live Site </a>
     <p class="project-description">Developed a multi-platform donation application featuring a Flutter mobile app and responsive web portal built with AngularJS and Laravel.</p>
     <ul class="project-features">
      <li>Created user-facing web application with AngularJS connected to Laravel back-end</li>
      <li>Designed secure admin panel for managing donations and campaign locations</li>
      <li>Built cross-platform mobile app using Flutter with Firebase Authentication</li>
      <li>Implemented centralized API for consistent data handling across platforms</li>
     </ul>
    </div>
    <div class="project-card">
     <h3 class="project-name">Refflow AC - Corporate Website</h3><a href="https://www.refflow.com" target="_blank" rel="noopener noreferrer" class="project-link"> 🌐 Visit Live Site </a>
     <p class="project-description">Developed a dynamic single-page corporate website using AngularJS and Laravel.</p>
     <ul class="project-features">
      <li>Utilized AngularJS to build modern, fast-loading interactive front-end</li>
      <li>Implemented lightweight Laravel back-end for contact forms and content management</li>
      <li>Created effective showcase of company services and information</li>
     </ul>
    </div>
    <div class="project-card">
     <h3 class="project-name">Shine Organics E-Commerce Projects</h3>
     <p class="project-description">Worked on two e-commerce platforms: Shine Organic (cosmetics) and SheShine (jewelry).</p>
     <ul class="project-features">
      <li>Designed and implemented dynamic front-end functionalities for both platforms</li>
      <li>Integrated MinIO object storage for efficient image handling</li>
      <li>Managed product photos and user-uploaded content with high performance</li>
     </ul>
    </div>
   </section>
   <section class="section">
    <h2 class="section-title">Languages</h2>
    <div class="languages">
     <div class="language-item">
      <h3>English</h3>
      <p>Professional Proficiency</p>
     </div>
     <div class="language-item">
      <h3>Tamil</h3>
      <p>Native Proficiency</p>
     </div>
    </div>
   </section>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Scroll-triggered animations for experience timeline
      const experienceItems = document.querySelectorAll('.experience-item');

      function checkExperienceVisibility() {
        const windowHeight = window.innerHeight;
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        experienceItems.forEach((item, index) => {
          const rect = item.getBoundingClientRect();
          const itemTop = rect.top + scrollTop;
          const itemBottom = itemTop + rect.height;
          const viewportTop = scrollTop;
          const viewportBottom = scrollTop + windowHeight;

          // Check if item is in viewport
          const isInViewport = itemBottom > viewportTop && itemTop < viewportBottom;
          const isAboveViewport = itemBottom < viewportTop;
          const isBelowViewport = itemTop > viewportBottom;

          // Determine if item is on left or right
          const isLeft = index % 2 === 0; // odd children (1st, 3rd, etc.) are on left

          if (isInViewport) {
            // Item is visible - animate in
            item.classList.remove('scroll-out-left', 'scroll-out-right');
            if (isLeft) {
              item.classList.add('scroll-animate-left');
            } else {
              item.classList.add('scroll-animate-right');
            }
          } else if (isAboveViewport) {
            // Item scrolled past - animate out upwards
            item.classList.remove('scroll-animate-left', 'scroll-animate-right');
            if (isLeft) {
              item.classList.add('scroll-out-left');
            } else {
              item.classList.add('scroll-out-right');
            }
          } else if (isBelowViewport) {
            // Item not yet visible - remove all animation classes
            item.classList.remove('scroll-animate-left', 'scroll-animate-right', 'scroll-out-left', 'scroll-out-right');
          }
        });
      }

      // Initial check
      checkExperienceVisibility();

      // Check on scroll with throttling for performance
      let ticking = false;
      window.addEventListener('scroll', function() {
        if (!ticking) {
          window.requestAnimationFrame(function() {
            checkExperienceVisibility();
            ticking = false;
          });
          ticking = true;
        }
      });
    });

    const defaultConfig = {
      name: "Poovarasan S",
      title: "Web Developer",
      phone: "+919597258671",
      email: "s.poovarasanpoov@gmail.com",
      linkedin: "www.linkedin.com/in/poovarasan0813",
      location: "Villupuram, Tamil Nadu",
      summary: "Dynamic and results-oriented Web Developer with over a year of hands-on experience in designing, developing, and deploying full-stack web and mobile applications. Proficient in AngularJS, Laravel (PHP), and Flutter, with a proven track record of building e-commerce platforms, booking systems, and donation applications from concept to completion. Skilled in API integration, payment gateway implementation, and creating comprehensive admin management dashboards.",
      background_dark: "#0f2027",
      glass_background: "rgba(255, 255, 255, 0.1)",
      text_primary: "#ffffff",
      accent_cyan: "#00d4ff",
      accent_green: "#00ff88"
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

      const bgDark = config.background_dark || defaultConfig.background_dark;
      const glassBg = config.glass_background || defaultConfig.glass_background;
      const textPrimary = config.text_primary || defaultConfig.text_primary;
      const accentCyan = config.accent_cyan || defaultConfig.accent_cyan;
      const accentGreen = config.accent_green || defaultConfig.accent_green;

      document.body.style.background = `linear-gradient(135deg, ${bgDark} 0%, #203a43 50%, #2c5364 100%)`;

      const glassElements = document.querySelectorAll('.header, .section');
      glassElements.forEach(el => {
        el.style.background = glassBg;
      });

      const primaryText = document.querySelectorAll('.name, .section-title, .contact-item, .summary-text, .project-description, .project-features li, .skill-category p');
      primaryText.forEach(el => {
        el.style.color = textPrimary;
      });

      const cyanAccents = document.querySelectorAll('.job-title, .contact-item svg, .project-link, .language-item p');
      cyanAccents.forEach(el => {
        if (el.tagName === 'svg') {
          el.style.fill = accentCyan;
        } else {
          el.style.color = accentCyan;
        }
      });

      const greenAccents = document.querySelectorAll('.skill-category h3, .project-name, .language-item h3');
      greenAccents.forEach(el => {
        el.style.color = accentGreen;
      });
    }

    function mapToCapabilities(config) {
      return {
        recolorables: [
          {
            get: () => config.background_dark || defaultConfig.background_dark,
            set: (value) => {
              config.background_dark = value;
              if (window.elementSdk) window.elementSdk.setConfig({ background_dark: value });
            }
          },
          {
            get: () => config.glass_background || defaultConfig.glass_background,
            set: (value) => {
              config.glass_background = value;
              if (window.elementSdk) window.elementSdk.setConfig({ glass_background: value });
            }
          },
          {
            get: () => config.text_primary || defaultConfig.text_primary,
            set: (value) => {
              config.text_primary = value;
              if (window.elementSdk) window.elementSdk.setConfig({ text_primary: value });
            }
          },
          {
            get: () => config.accent_cyan || defaultConfig.accent_cyan,
            set: (value) => {
              config.accent_cyan = value;
              if (window.elementSdk) window.elementSdk.setConfig({ accent_cyan: value });
            }
          },
          {
            get: () => config.accent_green || defaultConfig.accent_green,
            set: (value) => {
              config.accent_green = value;
              if (window.elementSdk) window.elementSdk.setConfig({ accent_green: value });
            }
          }
        ],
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
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9a05baf280ac3106',t:'MTc2MzQ1MDY4OC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
