
@extends('layouts.app')

@section('title', 'About Beyond Drive+ | Explore Odisha & Plan Your Journey')

@section('meta_description', 'Discover Beyond Drive+, your travel platform for exploring Odisha. Browse tour packages, discover destinations across 30 districts, plan memorable trips and enjoy exciting travel experiences.')

@section('content')

<style>
:root {
    --bd-orange: #f47b20;
    --bd-orange-dark: #d9610c;
    --bd-black: #111111;
    --bd-white: #ffffff;
    --bd-muted: #777777;
    --bd-light: #f7f7f5;
    --bd-border: #eaeaea;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

.about-page {
    width: 100%;
    overflow: hidden;
    background: white;
    color: var(--bd-black);
    font-family: inherit;
}

.about-page img {
    max-width: 100%;
}

.about-page a {
    text-decoration: none;
}

/* =========================
   COMMON STYLES
========================= */

.bd-container {
    width: 100%;
    max-width: 1200px;
    margin: auto;
}

.bd-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--bd-orange);
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.bd-label::before {
    content: "";
    width: 30px;
    height: 2px;
    background: var(--bd-orange);
}

.bd-heading {
    margin: 17px 0;
    font-size: clamp(35px, 4.5vw, 56px);
    font-weight: 900;
    line-height: 1.08;
    letter-spacing: -2px;
}

.bd-heading span {
    color: var(--bd-orange);
}

.bd-description {
    color: #737373;
    font-size: 14px;
    line-height: 1.9;
}

.bd-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 15px 25px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 800;
    transition: .3s ease;
    cursor: pointer;
}

.bd-btn-primary {
    background: var(--bd-orange);
    color: white;
}

.bd-btn-primary:hover {
    background: var(--bd-orange-dark);
    color: white;
    transform: translateY(-3px);
}

.bd-btn-outline {
    border: 1px solid #ddd;
    color: var(--bd-black);
}

.bd-btn-outline:hover {
    border-color: var(--bd-orange);
    color: var(--bd-orange);
}

.bd-center {
    text-align: center;
}

/* =========================
   HERO SECTION
========================= */

.bd-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 610px;
    background: white;
}

.bd-hero-content {
    display: flex;
    align-items: center;
    padding: 75px clamp(25px, 7vw, 100px);
}

.bd-hero-inner {
    max-width: 620px;
}

.bd-hero h1 {
    margin: 22px 0;
    font-size: clamp(45px, 5.5vw, 76px);
    font-weight: 900;
    line-height: .99;
    letter-spacing: -4px;
}

.bd-hero h1 span {
    color: var(--bd-orange);
}

.bd-hero-text {
    max-width: 520px;
    color: #707070;
    font-size: 15px;
    line-height: 1.95;
}

.bd-hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 30px;
}

.bd-hero-image {
    position: relative;
    min-height: 610px;
    overflow: hidden;
    background: #ddd;
}

.bd-hero-image img {
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0;
    object-fit: cover;
    transition: transform 1s ease;
}

.bd-hero-image:hover img {
    transform: scale(1.05);
}

.bd-hero-overlay {
    position: absolute;
    left: 30px;
    bottom: 30px;
    padding: 22px 27px;
    background: rgba(0,0,0,.75);
    backdrop-filter: blur(10px);
    border-radius: 14px;
    color: white;
}

.bd-hero-overlay strong {
    display: block;
    font-size: 17px;
}

.bd-hero-overlay small {
    display: block;
    margin-top: 7px;
    color: #ddd;
    font-size: 10px;
    letter-spacing: 2px;
}

/* =========================
   QUICK HIGHLIGHTS
========================= */

.bd-highlights {
    padding: 28px 20px;
    background: var(--bd-black);
    color: white;
}

.bd-highlights-grid {
    max-width: 1150px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
}

.bd-highlight {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    padding: 10px 15px;
    border-right: 1px solid #383838;
}

.bd-highlight:last-child {
    border-right: 0;
}

.bd-highlight-icon {
    color: var(--bd-orange);
    font-size: 25px;
}

.bd-highlight strong {
    display: block;
    font-size: 13px;
}

.bd-highlight small {
    display: block;
    margin-top: 4px;
    color: #aaa;
    font-size: 11px;
}

/* =========================
   ABOUT INTRO
========================= */

.bd-intro {
    padding: 100px 25px;
    background: var(--bd-light);
}

.bd-intro-inner {
    max-width: 900px;
    margin: auto;
    text-align: center;
}

.bd-intro h2 {
    margin: 20px auto;
    font-size: clamp(36px, 4.5vw, 57px);
    line-height: 1.1;
    font-weight: 900;
    letter-spacing: -2px;
}

.bd-intro h2 span {
    color: var(--bd-orange);
}

.bd-intro p {
    max-width: 820px;
    margin: 17px auto;
    color: #707070;
    font-size: 14px;
    line-height: 2;
}

/* =========================
   SERVICES
========================= */

.bd-services {
    padding: 100px clamp(20px, 6vw, 90px);
}

.bd-section-header {
    max-width: 1200px;
    margin: 0 auto 48px;
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 30px;
}

.bd-section-header h2 {
    max-width: 620px;
    margin: 15px 0 0;
    font-size: clamp(35px, 4vw, 54px);
    font-weight: 900;
    line-height: 1.08;
    letter-spacing: -2px;
}

.bd-section-header h2 span {
    color: var(--bd-orange);
}

.bd-section-header p {
    max-width: 350px;
    margin: 0;
    color: #777;
    font-size: 13px;
    line-height: 1.9;
}

.bd-services-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.bd-service-card {
    position: relative;
    min-width: 0;
    min-height: 335px;
    padding: 35px 30px;
    background: var(--bd-light);
    border: 1px solid #eee;
    border-radius: 18px;
    overflow: hidden;
    transition: .4s ease;
}

.bd-service-card:hover {
    background: var(--bd-black);
    border-color: var(--bd-black);
    transform: translateY(-8px);
}

.bd-service-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    background: rgba(244,123,32,.12);
    color: var(--bd-orange);
    font-size: 27px;
}

.bd-service-number {
    position: absolute;
    top: 32px;
    right: 30px;
    color: #d3d3ce;
    font-size: 12px;
    font-weight: 900;
}

.bd-service-card h3 {
    margin: 28px 0 13px;
    font-size: 22px;
    font-weight: 900;
    transition: .3s;
}

.bd-service-card p {
    color: #777;
    font-size: 13px;
    line-height: 1.9;
    transition: .3s;
}

.bd-service-card:hover h3 {
    color: white;
}

.bd-service-card:hover p {
    color: #aaa;
}

.bd-service-link {
    display: inline-block;
    margin-top: 16px;
    color: var(--bd-orange);
    font-size: 13px;
    font-weight: 900;
}

/* =========================
   EXPLORE ODISHA
========================= */

.bd-explore {
    padding: 100px clamp(20px, 6vw, 90px);
    background: var(--bd-light);
}

.bd-explore-header {
    max-width: 750px;
    margin: 0 auto 45px;
    text-align: center;
}

.bd-explore-header h2 {
    margin: 18px 0;
    font-size: clamp(35px, 4vw, 52px);
    font-weight: 900;
    line-height: 1.1;
    letter-spacing: -2px;
}

.bd-explore-header h2 span {
    color: var(--bd-orange);
}

.bd-explore-header p {
    color: #777;
    font-size: 14px;
    line-height: 1.9;
}

.bd-explore-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.bd-explore-card {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 24px;
    background: white;
    border: 1px solid #eee;
    border-radius: 15px;
    transition: .3s ease;
}

.bd-explore-card:hover {
    border-color: var(--bd-orange);
    transform: translateY(-5px);
}

.bd-explore-icon {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: #fff1e6;
    font-size: 25px;
}

.bd-explore-card h3 {
    margin: 0 0 6px;
    font-size: 16px;
    font-weight: 900;
}

.bd-explore-card p {
    margin: 0;
    color: #888;
    font-size: 11px;
    line-height: 1.6;
}

.bd-explore-bottom {
    margin-top: 38px;
    text-align: center;
}

/* =========================
   DESTINATIONS
========================= */

.bd-destinations {
    padding: 100px 25px;
    background: white;
}

.bd-destination-inner {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 65px;
}

.bd-destination-image {
    position: relative;
    height: 430px;
    overflow: hidden;
    border-radius: 20px;
    background: #ddd;
}

.bd-destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .7s;
}

.bd-destination-image:hover img {
    transform: scale(1.06);
}

.bd-destination-badge {
    position: absolute;
    left: 20px;
    bottom: 20px;
    padding: 14px 20px;
    background: white;
    border-radius: 10px;
    color: var(--bd-black);
    font-size: 12px;
    font-weight: 900;
}

.bd-destination-content h2 {
    margin: 18px 0;
    font-size: clamp(36px, 4vw, 51px);
    font-weight: 900;
    line-height: 1.08;
    letter-spacing: -2px;
}

.bd-destination-content h2 span {
    color: var(--bd-orange);
}

.bd-destination-content p {
    color: #777;
    font-size: 14px;
    line-height: 1.9;
}

.bd-district-list {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin: 24px 0;
}

.bd-district-list span {
    padding: 9px 14px;
    background: var(--bd-light);
    border-radius: 30px;
    color: #555;
    font-size: 11px;
    font-weight: 700;
}

/* =========================
   FEATURED TOUR EXPERIENCES
========================= */

.bd-tours {
    padding: 95px clamp(20px, 6vw, 90px);
    background: var(--bd-black);
    color: white;
}

.bd-tours-header {
    max-width: 1200px;
    margin: 0 auto 45px;
}

.bd-tours-header h2 {
    margin: 17px 0;
    font-size: clamp(35px, 4vw, 53px);
    font-weight: 900;
    letter-spacing: -2px;
}

.bd-tours-header h2 span {
    color: var(--bd-orange);
}

.bd-tours-header p {
    max-width: 580px;
    color: #aaa;
    font-size: 13px;
    line-height: 1.9;
}

.bd-tour-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.bd-tour-card {
    min-width: 0;
    padding: 27px;
    border: 1px solid #333;
    border-radius: 16px;
    background: #1b1b1b;
    transition: .3s;
}

.bd-tour-card:hover {
    border-color: var(--bd-orange);
    transform: translateY(-5px);
}

.bd-tour-icon {
    color: var(--bd-orange);
    font-size: 27px;
}

.bd-tour-card h3 {
    margin: 20px 0 12px;
    font-size: 19px;
    font-weight: 900;
}

.bd-tour-card p {
    min-height: 75px;
    color: #aaa;
    font-size: 12px;
    line-height: 1.9;
}

.bd-tour-card a {
    display: inline-block;
    margin-top: 13px;
    color: var(--bd-orange);
    font-size: 12px;
    font-weight: 900;
}

/* =========================
   BOOKING PROCESS
========================= */

.bd-process {
    padding: 100px 25px;
    background: white;
}

.bd-process-inner {
    max-width: 1150px;
    margin: auto;
}

.bd-process-header {
    max-width: 700px;
    margin: 0 auto 55px;
    text-align: center;
}

.bd-process-header h2 {
    margin: 17px 0;
    font-size: clamp(35px, 4vw, 52px);
    font-weight: 900;
    letter-spacing: -2px;
}

.bd-process-header h2 span {
    color: var(--bd-orange);
}

.bd-process-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.bd-process-card {
    position: relative;
    padding: 28px 22px;
    text-align: center;
    background: var(--bd-light);
    border-radius: 16px;
}

.bd-process-number {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    background: var(--bd-orange);
    color: white;
    border-radius: 50%;
    font-size: 18px;
    font-weight: 900;
}

.bd-process-card h3 {
    margin: 0 0 12px;
    font-size: 17px;
    font-weight: 900;
}

.bd-process-card p {
    margin: 0;
    color: #777;
    font-size: 12px;
    line-height: 1.8;
}

/* =========================
   WHY CHOOSE US
========================= */

.bd-why {
    padding: 100px clamp(20px, 6vw, 90px);
    background: var(--bd-light);
}

.bd-why-header {
    max-width: 720px;
    margin: 0 auto 55px;
    text-align: center;
}

.bd-why-header h2 {
    margin: 18px 0;
    font-size: clamp(35px, 4.5vw, 55px);
    font-weight: 900;
    line-height: 1.1;
    letter-spacing: -2px;
}

.bd-why-header h2 span {
    color: var(--bd-orange);
}

.bd-why-header p {
    color: #777;
    font-size: 14px;
    line-height: 1.9;
}

.bd-why-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.bd-why-card {
    position: relative;
    min-width: 0;
    min-height: 275px;
    padding: 32px 28px;
    background: white;
    border: 1px solid #eee;
    border-radius: 17px;
    transition: .35s ease;
}

.bd-why-card:hover {
    background: var(--bd-black);
    border-color: var(--bd-black);
    transform: translateY(-7px);
}

.bd-why-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(244,123,32,.12);
    border-radius: 15px;
    font-size: 26px;
}

.bd-why-number {
    position: absolute;
    top: 30px;
    right: 28px;
    color: #d4d4d0;
    font-size: 12px;
    font-weight: 900;
}

.bd-why-card h3 {
    margin: 25px 0 12px;
    font-size: 19px;
    font-weight: 900;
    transition: .3s;
}

.bd-why-card p {
    margin: 0;
    color: #777;
    font-size: 12px;
    line-height: 1.9;
    transition: .3s;
}

.bd-why-card:hover h3 {
    color: white;
}

.bd-why-card:hover p {
    color: #aaa;
}

.bd-why-card:hover .bd-why-number {
    color: var(--bd-orange);
}

/* =========================
   MISSION AND VISION
========================= */

.bd-mission {
    padding: 100px clamp(20px, 6vw, 90px);
    background: var(--bd-black);
    color: white;
}

.bd-mission-inner {
    max-width: 1200px;
    margin: auto;
}

.bd-mission-top {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 75px;
    align-items: center;
}

.bd-mission-heading h2 {
    margin: 20px 0;
    font-size: clamp(38px, 4.5vw, 60px);
    font-weight: 900;
    line-height: 1.05;
    letter-spacing: -2px;
}

.bd-mission-heading h2 span {
    color: var(--bd-orange);
}

.bd-mission-description p {
    color: #aaa;
    font-size: 14px;
    line-height: 2;
}

.bd-mission-description strong {
    color: white;
}

.bd-values {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    margin-top: 65px;
    border-top: 1px solid #333;
    border-bottom: 1px solid #333;
}

.bd-value {
    padding: 32px 25px;
    border-right: 1px solid #333;
}

.bd-value:last-child {
    border-right: 0;
}

.bd-value span {
    color: var(--bd-orange);
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 2px;
}

.bd-value h3 {
    margin: 18px 0 10px;
    font-size: 19px;
}

.bd-value p {
    color: #999;
    font-size: 12px;
    line-height: 1.9;
}

/* =========================
   SELF DRIVE SECTION
========================= */

.bd-rental {
    padding: 95px 25px;
    background: white;
}

.bd-rental-inner {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 65px;
}

.bd-rental-content h2 {
    margin: 17px 0;
    font-size: clamp(35px, 4vw, 52px);
    font-weight: 900;
    line-height: 1.08;
    letter-spacing: -2px;
}

.bd-rental-content h2 span {
    color: var(--bd-orange);
}

.bd-rental-content p {
    color: #777;
    font-size: 14px;
    line-height: 1.9;
}

.bd-rental-points {
    margin: 23px 0;
}

.bd-rental-point {
    display: flex;
    gap: 12px;
    margin-bottom: 15px;
    color: #555;
    font-size: 13px;
    line-height: 1.8;
}

.bd-rental-point span {
    color: var(--bd-orange);
    font-weight: 900;
}

.bd-rental-image {
    height: 400px;
    overflow: hidden;
    border-radius: 20px;
}

.bd-rental-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .7s;
}

.bd-rental-image:hover img {
    transform: scale(1.06);
}

/* =========================
   CUSTOMER SUPPORT
========================= */

.bd-support {
    padding: 85px 25px;
    background: var(--bd-light);
}

.bd-support-inner {
    max-width: 1100px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 50px;
}

.bd-support-content h2 {
    margin: 17px 0;
    font-size: clamp(34px, 4vw, 48px);
    font-weight: 900;
    line-height: 1.1;
}

.bd-support-content h2 span {
    color: var(--bd-orange);
}

.bd-support-content p {
    color: #777;
    font-size: 13px;
    line-height: 1.9;
}

.bd-support-card {
    padding: 35px;
    background: white;
    border: 1px solid #eee;
    border-radius: 18px;
}

.bd-support-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 17px 0;
    border-bottom: 1px solid #eee;
}

.bd-support-item:last-child {
    border-bottom: 0;
}

.bd-support-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #fff1e6;
    border-radius: 12px;
    color: var(--bd-orange);
    font-size: 20px;
}

.bd-support-item small {
    display: block;
    margin-bottom: 5px;
    color: #888;
    font-size: 11px;
}

.bd-support-item strong,
.bd-support-item a {
    color: #111;
    font-size: 14px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

/* =========================
   FAQ
========================= */

.bd-faq {
    padding: 100px 25px;
    background: white;
}

.bd-faq-inner {
    max-width: 850px;
    margin: auto;
}

.bd-faq-header {
    margin-bottom: 40px;
    text-align: center;
}

.bd-faq-header h2 {
    margin: 17px 0;
    font-size: clamp(35px, 4vw, 50px);
    font-weight: 900;
    letter-spacing: -2px;
}

.bd-faq-header h2 span {
    color: var(--bd-orange);
}

.bd-faq-item {
    margin-bottom: 13px;
    padding: 0 22px;
    border: 1px solid #eee;
    border-radius: 12px;
    background: var(--bd-light);
}

.bd-faq-item summary {
    position: relative;
    padding: 20px 28px 20px 0;
    cursor: pointer;
    list-style: none;
    font-size: 14px;
    font-weight: 800;
}

.bd-faq-item summary::-webkit-details-marker {
    display: none;
}

.bd-faq-item summary::after {
    content: "+";
    position: absolute;
    right: 0;
    top: 17px;
    color: var(--bd-orange);
    font-size: 23px;
}

.bd-faq-item[open] summary::after {
    content: "−";
}

.bd-faq-answer {
    padding: 0 0 20px;
    color: #777;
    font-size: 13px;
    line-height: 1.9;
}

/* =========================
   IMPORTANT INFORMATION
========================= */

.bd-information {
    padding: 55px 25px;
    background: white;
}

.bd-information-inner {
    max-width: 1100px;
    margin: auto;
    padding: 30px 35px;
    background: #fff8f2;
    border-left: 4px solid var(--bd-orange);
    border-radius: 9px;
}

.bd-information-inner h3 {
    margin: 0 0 13px;
    font-size: 19px;
    font-weight: 900;
}

.bd-information-inner p {
    margin: 0;
    color: #707070;
    font-size: 12px;
    line-height: 1.9;
}

/* =========================
   FINAL CTA
========================= */

.bd-cta {
    position: relative;
    padding: 100px 25px;
    background: var(--bd-orange);
    text-align: center;
    color: white;
}

.bd-cta-inner {
    max-width: 760px;
    margin: auto;
}

.bd-cta h2 {
    margin: 0;
    font-size: clamp(38px, 5vw, 62px);
    font-weight: 900;
    line-height: 1.05;
    letter-spacing: -2px;
}

.bd-cta p {
    max-width: 570px;
    margin: 20px auto 30px;
    color: rgba(255,255,255,.92);
    font-size: 14px;
    line-height: 1.9;
}

.bd-cta-buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 13px;
}

.bd-cta .bd-btn {
    background: white;
    color: var(--bd-black);
}

.bd-cta .bd-btn:hover {
    background: var(--bd-black);
    color: white;
    transform: translateY(-3px);
}

/* =========================
   SCROLL ANIMATION
========================= */

.bd-animate {
    opacity: 0;
    transform: translateY(25px);
    transition: opacity .75s ease, transform .75s ease;
}

.bd-animate.bd-show {
    opacity: 1;
    transform: translateY(0);
}

/* =========================
   TABLET RESPONSIVE
========================= */

@media(max-width: 1000px) {

    .bd-hero {
        grid-template-columns: 1fr 1fr;
    }

    .bd-hero-content {
        padding: 60px 30px;
    }

    .bd-hero h1 {
        font-size: 52px;
    }

    .bd-services-grid,
    .bd-why-grid,
    .bd-tour-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bd-explore-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bd-process-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bd-destination-inner,
    .bd-rental-inner {
        gap: 35px;
    }

    .bd-mission-top {
        grid-template-columns: 1fr 1fr;
        gap: 35px;
    }

}

@media(max-width: 700px) {

    .bd-hero {
        grid-template-columns: 1fr;
    }

    .bd-hero-content {
        padding: 65px 25px;
    }

    .bd-hero h1 {
        font-size: 49px;
    }

    .bd-hero-image {
        min-height: 380px;
    }

    .bd-highlights-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .bd-highlight {
        justify-content: flex-start;
        border-right: 0;
        padding: 16px 10px;
    }

    .bd-section-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .bd-destination-inner,
    .bd-rental-inner,
    .bd-support-inner {
        grid-template-columns: 1fr;
    }

    .bd-destination-image {
        height: 330px;
    }

    .bd-rental-image {
        height: 320px;
    }

    .bd-mission-top {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .bd-values {
        grid-template-columns: 1fr;
    }

    .bd-value {
        border-right: 0;
        border-bottom: 1px solid #333;
        padding: 25px 5px;
    }

    .bd-value:last-child {
        border-bottom: 0;
    }

}

/* =========================
   MOBILE RESPONSIVE
========================= */

@media(max-width: 480px) {

    .bd-hero-content {
        padding: 55px 20px;
    }

    .bd-hero h1 {
        font-size: 43px;
        letter-spacing: -2.5px;
    }

    .bd-hero-text {
        font-size: 13px;
    }

    .bd-hero-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .bd-hero-buttons .bd-btn {
        width: 100%;
    }

    .bd-hero-image {
        min-height: 300px;
    }

    .bd-hero-overlay {
        left: 15px;
        bottom: 15px;
        padding: 15px;
    }

    .bd-highlight {
        gap: 9px;
    }

    .bd-highlight-icon {
        font-size: 20px;
    }

    .bd-highlight strong {
        font-size: 11px;
    }

    .bd-highlight small {
        font-size: 10px;
    }

    .bd-intro,
    .bd-services,
    .bd-explore,
    .bd-destinations,
    .bd-tours,
    .bd-process,
    .bd-why,
    .bd-mission,
    .bd-rental,
    .bd-support,
    .bd-faq {
        padding-top: 65px;
        padding-bottom: 65px;
    }

    .bd-intro {
        padding-left: 20px;
        padding-right: 20px;
    }

    .bd-intro h2,
    .bd-heading {
        font-size: 35px;
        letter-spacing: -1.5px;
    }

    .bd-services-grid,
    .bd-why-grid,
    .bd-tour-grid,
    .bd-explore-grid,
    .bd-process-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .bd-service-card {
        min-height: auto;
        padding: 28px 23px;
    }

    .bd-explore-card {
        padding: 19px;
    }

    .bd-tour-card {
        padding: 24px;
    }

    .bd-tour-card p {
        min-height: 0;
    }

    .bd-why-card {
        min-height: auto;
        padding: 27px 23px;
    }

    .bd-support-card {
        padding: 20px;
    }

    .bd-information {
        padding: 45px 18px;
    }

    .bd-information-inner {
        padding: 24px 19px;
    }

    .bd-cta {
        padding: 70px 20px;
    }

    .bd-cta h2 {
        font-size: 39px;
    }

    .bd-cta-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .bd-cta-buttons .bd-btn {
        width: 100%;
    }

}

@media(prefers-reduced-motion: reduce) {

    .about-page *,
    .about-page *::before,
    .about-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }

    .bd-animate {
        opacity: 1;
        transform: none;
    }

}
</style>


<div class="about-page">

    <!-- =========================
         01. HERO
    ========================== -->

    <section class="bd-hero">

        <div class="bd-hero-content">

            <div class="bd-hero-inner bd-animate">

                <div class="bd-label">
                    Welcome To Beyond Drive+
                </div>

                <h1>
                    Discover More.
                    Travel <span>Beyond.</span>
                </h1>

                <p class="bd-hero-text">
                    Your journey deserves more than an ordinary
                    experience. Discover the beautiful destinations
                    of Odisha, explore thoughtfully planned tour
                    packages and find exciting ways to experience
                    every journey with Beyond Drive+.
                </p>

                <div class="bd-hero-buttons">

                    <a href="{{ url('/packages') }}"
                       class="bd-btn bd-btn-primary">

                        Explore Tour Packages <span>→</span>

                    </a>

                    <a href="{{ url('/destinations') }}"
                       class="bd-btn bd-btn-outline">

                        Explore Destinations

                    </a>

                </div>

            </div>

        </div>


        <div class="bd-hero-image">

            <img
                src="{{ asset('images/bhubaneswar.jpg') }}"
                alt="Explore Odisha with Beyond Drive+"
                fetchpriority="high"
            >

            <div class="bd-hero-overlay">

                <strong>Discover. Travel. Experience.</strong>

                <small>ODISHA • INDIA</small>

            </div>

        </div>

    </section>


    <!-- =========================
         02. QUICK HIGHLIGHTS
    ========================== -->

    <section class="bd-highlights">

        <div class="bd-highlights-grid">

            <div class="bd-highlight">
                <div class="bd-highlight-icon">📍</div>
                <div>
                    <strong>30 Districts</strong>
                    <small>Explore Odisha</small>
                </div>
            </div>

            <div class="bd-highlight">
                <div class="bd-highlight-icon">🗺️</div>
                <div>
                    <strong>Multiple Destinations</strong>
                    <small>Discover New Places</small>
                </div>
            </div>

            <div class="bd-highlight">
                <div class="bd-highlight-icon">🎒</div>
                <div>
                    <strong>Travel Experiences</strong>
                    <small>Explore Your Way</small>
                </div>
            </div>

            <div class="bd-highlight">
                <div class="bd-highlight-icon">☎</div>
                <div>
                    <strong>Travel Assistance</strong>
                    <small>We're Here To Help</small>
                </div>
            </div>

        </div>

    </section>


    <!-- =========================
         03. WHO WE ARE
    ========================== -->

    <section class="bd-intro" id="our-story">

        <div class="bd-intro-inner bd-animate">

            <div class="bd-label">
                Who We Are
            </div>

            <h2>
                Your Journey Begins
                <span>Beyond Ordinary.</span>
            </h2>

            <p>
                Beyond Drive+ is a travel platform created to bring
                travellers closer to the incredible destinations
                and experiences of Odisha. We aim to make travel
                discovery easier by bringing destinations, tour
                packages and travel information together in one place.
            </p>

            <p>
                From the spiritual beauty of ancient temples to
                breathtaking waterfalls, peaceful hill destinations,
                wildlife sanctuaries and beautiful beaches, Odisha
                offers countless experiences waiting to be explored.
            </p>

            <p>
                Whether you are planning a family holiday, a weekend
                getaway, a spiritual journey, an adventure or a
                refreshing outing, Beyond Drive+ helps you discover
                possibilities for your next journey.
            </p>

        </div>

    </section>


    <!-- =========================
         04. OUR SERVICES
    ========================== -->

    <section class="bd-services" id="services">

        <div class="bd-section-header bd-animate">

            <div>

                <div class="bd-label">
                    What We Offer
                </div>

                <h2>
                    Everything For
                    Your Next <span>Journey.</span>
                </h2>

            </div>

            <p>
                Explore destinations, discover travel packages
                and find experiences that match your interests,
                preferences and travel plans.
            </p>

        </div>


        <div class="bd-services-grid">

            <div class="bd-service-card bd-animate">

                <span class="bd-service-number">01</span>

                <div class="bd-service-icon">✈️</div>

                <h3>Tour Packages</h3>

                <p>
                    Discover weekend getaways, multi-day tours,
                    family holidays, spiritual journeys, adventure
                    trips and destination-based travel experiences.
                </p>

                <a href="{{ url('/packages') }}"
                   class="bd-service-link">
                    Explore Packages ↗
                </a>

            </div>


            <div class="bd-service-card bd-animate">

                <span class="bd-service-number">02</span>

                <div class="bd-service-icon">📍</div>

                <h3>Destination Discovery</h3>

                <p>
                    Explore temples, beaches, waterfalls, hills,
                    wildlife sanctuaries, lakes, historical places
                    and hidden destinations across Odisha.
                </p>

                <a href="{{ url('/destinations') }}"
                   class="bd-service-link">
                    Discover Destinations ↗
                </a>

            </div>


            <div class="bd-service-card bd-animate">

                <span class="bd-service-number">03</span>

                <div class="bd-service-icon">🌴</div>

                <h3>Day Picnics & Outings</h3>

                <p>
                    Enjoy refreshing short excursions and
                    group outing experiences. Make time for
                    friends, family and memorable moments.
                </p>

                <a href="{{ url('/contact') }}"
                   class="bd-service-link">
                    Plan An Outing ↗
                </a>

            </div>


            <div class="bd-service-card bd-animate">

                <span class="bd-service-number">04</span>

                <div class="bd-service-icon">🚗</div>

                <h3>Self-Drive Rentals</h3>

                <p>
                    Explore self-drive rental possibilities
                    through our private vehicle-owner partnerships,
                    subject to eligibility and rental terms.
                </p>

                <a href="{{ url('/contact') }}"
                   class="bd-service-link">
                    Contact Us ↗
                </a>

            </div>


            <div class="bd-service-card bd-animate">

                <span class="bd-service-number">05</span>

                <div class="bd-service-icon">🏛️</div>

                <h3>Heritage & Spiritual Travel</h3>

                <p>
                    Discover Odisha's cultural heritage,
                    magnificent temples, historic monuments,
                    spiritual destinations and traditional places.
                </p>

                <a href="{{ url('/destinations') }}"
                   class="bd-service-link">
                    Explore Places ↗
                </a>

            </div>


            <div class="bd-service-card bd-animate">

                <span class="bd-service-number">06</span>

                <div class="bd-service-icon">🤝</div>

                <h3>Travel Assistance</h3>

                <p>
                    Have questions about a destination, tour
                    package or travel plan? Connect with our
                    support team for assistance.
                </p>

                <a href="{{ url('/contact') }}"
                   class="bd-service-link">
                    Get In Touch ↗
                </a>

            </div>

        </div>

    </section>


    <!-- =========================
         05. EXPLORE ODISHA
    ========================== -->

    <section class="bd-explore">

        <div class="bd-explore-header bd-animate">

            <div class="bd-label">
                Explore The Beauty Of Odisha
            </div>

            <h2>
                One State.
                <span>Countless Experiences.</span>
            </h2>

            <p>
                Discover the diverse beauty of Odisha through
                its temples, nature, beaches, wildlife, heritage
                and breathtaking landscapes.
            </p>

        </div>


        <div class="bd-explore-grid">

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🛕</div>
                <div>
                    <h3>Temples</h3>
                    <p>Ancient architecture and spiritual journeys.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">💧</div>
                <div>
                    <h3>Waterfalls</h3>
                    <p>Discover refreshing natural wonders.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">⛰️</div>
                <div>
                    <h3>Hill Stations</h3>
                    <p>Explore scenic hills and mountain views.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🏖️</div>
                <div>
                    <h3>Sea Beaches</h3>
                    <p>Enjoy beautiful coastal destinations.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🐅</div>
                <div>
                    <h3>Wildlife</h3>
                    <p>Experience nature and wildlife sanctuaries.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🌊</div>
                <div>
                    <h3>Lakes & Dams</h3>
                    <p>Discover peaceful waterside destinations.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🏰</div>
                <div>
                    <h3>Royal Heritage</h3>
                    <p>Explore historic palaces and royal stories.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🏛️</div>
                <div>
                    <h3>Historical Places</h3>
                    <p>Discover Odisha's rich cultural history.</p>
                </div>
            </div>

            <div class="bd-explore-card bd-animate">
                <div class="bd-explore-icon">🌳</div>
                <div>
                    <h3>Parks & Gardens</h3>
                    <p>Enjoy greenery and peaceful surroundings.</p>
                </div>
            </div>

        </div>


        <div class="bd-explore-bottom bd-animate">

            <a href="{{ url('/destinations') }}"
               class="bd-btn bd-btn-primary">

                Explore All Destinations →

            </a>

        </div>

    </section>


    <!-- =========================
         06. 30 DISTRICTS
    ========================== -->

    <section class="bd-destinations">

        <div class="bd-destination-inner">

            <div class="bd-destination-image bd-animate">

                <img
                    src="{{ asset('images/bhubaneswar.jpg') }}"
                    alt="Explore Odisha destinations"
                    loading="lazy"
                >

                <div class="bd-destination-badge">
                    Discover Odisha • 30 Districts
                </div>

            </div>


            <div class="bd-destination-content bd-animate">

                <div class="bd-label">
                    Discover More Places
                </div>

                <h2>
                    Explore Odisha,
                    <span>District By District.</span>
                </h2>

                <p>
                    Every district of Odisha has its own unique
                    identity, culture, natural beauty and history.
                    Beyond Drive+ helps you discover destinations
                    across all 30 districts through an organised
                    destination discovery experience.
                </p>

                <p>
                    From Puri's spiritual attractions and coastal
                    beauty to Koraput's scenic hills, Sambalpur's
                    heritage and Mayurbhanj's natural landscapes,
                    there is always something new to explore.
                </p>

                <div class="bd-district-list">

                    <span>Puri</span>
                    <span>Khordha</span>
                    <span>Cuttack</span>
                    <span>Koraput</span>
                    <span>Sambalpur</span>
                    <span>Mayurbhanj</span>
                    <span>Ganjam</span>
                    <span>Balasore</span>
                    <span>Kandhamal</span>
                    <span>Angul</span>
                    <span>+ More Districts</span>

                </div>

                <a href="{{ url('/destinations') }}"
                   class="bd-btn bd-btn-primary">

                    Explore Odisha →

                </a>

            </div>

        </div>

    </section>


    <!-- =========================
         07. FEATURED TOUR EXPERIENCES
    ========================== -->

    <section class="bd-tours">

        <div class="bd-tours-header bd-animate">

            <div class="bd-label">
                Travel Inspiration
            </div>

            <h2>
                Discover Your Next
                <span>Adventure.</span>
            </h2>

            <p>
                Explore different kinds of journeys through
                our destination-based tour experiences.
                Find a trip that matches your interests.
            </p>

        </div>


        <div class="bd-tour-grid">

            <div class="bd-tour-card bd-animate">

                <div class="bd-tour-icon">🏖️</div>

                <h3>Beach & Coastal Getaways</h3>

                <p>
                    Experience the beauty of Puri, Konark,
                    Chandrabhaga and Odisha's beautiful coastline.
                </p>

                <a href="{{ url('/packages') }}">
                    Explore Beach Tours ↗
                </a>

            </div>


            <div class="bd-tour-card bd-animate">

                <div class="bd-tour-icon">⛰️</div>

                <h3>Hill & Nature Adventures</h3>

                <p>
                    Discover Koraput, Deomali, Tensa,
                    waterfalls and the natural beauty of Odisha.
                </p>

                <a href="{{ url('/packages') }}">
                    Explore Nature Tours ↗
                </a>

            </div>


            <div class="bd-tour-card bd-animate">

                <div class="bd-tour-icon">🛕</div>

                <h3>Spiritual Journeys</h3>

                <p>
                    Visit famous temples, sacred places and
                    spiritual destinations across Odisha.
                </p>

                <a href="{{ url('/packages') }}">
                    Explore Spiritual Tours ↗
                </a>

            </div>


            <div class="bd-tour-card bd-animate">

                <div class="bd-tour-icon">🌿</div>

                <h3>Wildlife & Forest Trips</h3>

                <p>
                    Discover forests, wildlife destinations
                    and the natural diversity of Odisha.
                </p>

                <a href="{{ url('/packages') }}">
                    Explore Nature Experiences ↗
                </a>

            </div>


            <div class="bd-tour-card bd-animate">

                <div class="bd-tour-icon">👨‍👩‍👧‍👦</div>

                <h3>Family & Weekend Trips</h3>

                <p>
                    Find interesting travel options for
                    family holidays and weekend getaways.
                </p>

                <a href="{{ url('/packages') }}">
                    Explore Family Trips ↗
                </a>

            </div>


            <div class="bd-tour-card bd-animate">

                <div class="bd-tour-icon">🏛️</div>

                <h3>Heritage & Culture</h3>

                <p>
                    Discover Odisha's historic architecture,
                    cultural attractions and heritage sites.
                </p>

                <a href="{{ url('/packages') }}">
                    Explore Heritage Tours ↗
                </a>

            </div>

        </div>


        <div class="bd-explore-bottom" style="margin-top:40px;">

            <a href="{{ url('/packages') }}"
               class="bd-btn bd-btn-primary">

                View All Tour Packages →

            </a>

        </div>

    </section>


    <!-- =========================
         08. HOW IT WORKS
    ========================== -->

    <section class="bd-process">

        <div class="bd-process-inner">

            <div class="bd-process-header bd-animate">

                <div class="bd-label">
                    Simple Travel Planning
                </div>

                <h2>
                    Your Next Trip In
                    <span>Four Steps.</span>
                </h2>

                <p class="bd-description">
                    Discover a destination, find a suitable
                    package and connect with us to plan
                    your next travel experience.
                </p>

            </div>


            <div class="bd-process-grid">

                <div class="bd-process-card bd-animate">

                    <div class="bd-process-number">01</div>

                    <h3>Explore</h3>

                    <p>
                        Browse destinations and discover
                        places you would love to visit.
                    </p>

                </div>


                <div class="bd-process-card bd-animate">

                    <div class="bd-process-number">02</div>

                    <h3>Choose</h3>

                    <p>
                        Explore tour packages and select
                        an experience that suits your plans.
                    </p>

                </div>


                <div class="bd-process-card bd-animate">

                    <div class="bd-process-number">03</div>

                    <h3>Connect</h3>

                    <p>
                        Contact our team to discuss package
                        details and booking requirements.
                    </p>

                </div>


                <div class="bd-process-card bd-animate">

                    <div class="bd-process-number">04</div>

                    <h3>Travel</h3>

                    <p>
                        Review your booking confirmation
                        and get ready for your journey.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         09. WHY CHOOSE US
    ========================== -->

    <section class="bd-why">

        <div class="bd-why-header bd-animate">

            <div class="bd-label">
                The Beyond Drive+ Advantage
            </div>

            <h2>
                Why Choose
                <span>Beyond Drive+?</span>
            </h2>

            <p>
                We bring destination discovery, travel experiences
                and helpful travel information together to make
                planning your next journey easier.
            </p>

        </div>


        <div class="bd-why-grid">

            <div class="bd-why-card bd-animate">

                <div class="bd-why-icon">🗺️</div>

                <span class="bd-why-number">01</span>

                <h3>Explore More Destinations</h3>

                <p>
                    Discover destinations across Odisha's
                    30 districts, from popular attractions
                    to lesser-known places.
                </p>

            </div>


            <div class="bd-why-card bd-animate">

                <div class="bd-why-icon">✈️</div>

                <span class="bd-why-number">02</span>

                <h3>Multiple Travel Experiences</h3>

                <p>
                    Explore weekend getaways, multi-day
                    tours, family experiences and different
                    destination-based journeys.
                </p>

            </div>


            <div class="bd-why-card bd-animate">

                <div class="bd-why-icon">🔎</div>

                <span class="bd-why-number">03</span>

                <h3>Easy Destination Discovery</h3>

                <p>
                    Browse places by district and destination
                    category to find locations that match
                    your interests.
                </p>

            </div>


            <div class="bd-why-card bd-animate">

                <div class="bd-why-icon">🎯</div>

                <span class="bd-why-number">04</span>

                <h3>Different Travel Interests</h3>

                <p>
                    Find spiritual, adventure, nature,
                    beach, wildlife, heritage and family
                    travel experiences.
                </p>

            </div>


            <div class="bd-why-card bd-animate">

                <div class="bd-why-icon">🤝</div>

                <span class="bd-why-number">05</span>

                <h3>Travel Assistance</h3>

                <p>
                    Connect with our travel support team
                    for questions about destinations,
                    packages and your travel plans.
                </p>

            </div>


            <div class="bd-why-card bd-animate">

                <div class="bd-why-icon">🚗</div>

                <span class="bd-why-number">06</span>

                <h3>Flexible Travel Options</h3>

                <p>
                    Discover different ways to travel,
                    including tour experiences, outings
                    and self-drive rental options.
                </p>

            </div>

        </div>

    </section>


    <!-- =========================
         10. OUR MISSION
    ========================== -->

    <section class="bd-mission">

        <div class="bd-mission-inner">

            <div class="bd-mission-top">

                <div class="bd-mission-heading bd-animate">

                    <div class="bd-label">
                        Our Vision & Mission
                    </div>

                    <h2>
                        Making Every
                        Journey
                        <span>Count.</span>
                    </h2>

                </div>


                <div class="bd-mission-description bd-animate">

                    <p>
                        We believe travel is more than simply
                        reaching a destination. It is about
                        experiencing different cultures,
                        discovering new places and creating
                        memories along the way.
                    </p>

                    <p>
                        Our mission is to make discovering
                        destinations and planning travel
                        experiences more accessible through
                        useful information, organised tour
                        packages and convenient travel choices.
                    </p>

                    <p>
                        Starting from Odisha, we aspire to
                        bring more destinations and travel
                        opportunities within reach of travellers.
                    </p>

                </div>

            </div>


            <div class="bd-values">

                <div class="bd-value bd-animate">

                    <span>01 / DISCOVER</span>

                    <h3>Explore New Places</h3>

                    <p>
                        Encourage travellers to discover
                        destinations, cultures and
                        experiences beyond the ordinary.
                    </p>

                </div>


                <div class="bd-value bd-animate">

                    <span>02 / EXPERIENCE</span>

                    <h3>Create Memories</h3>

                    <p>
                        Make every journey an opportunity
                        to enjoy new experiences and
                        meaningful moments.
                    </p>

                </div>


                <div class="bd-value bd-animate">

                    <span>03 / CONNECT</span>

                    <h3>Bring Travel Together</h3>

                    <p>
                        Connect travellers with destinations,
                        packages and travel possibilities
                        through one platform.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         11. SELF DRIVE RENTALS
    ========================== -->

    <section class="bd-rental">

        <div class="bd-rental-inner">

            <div class="bd-rental-content bd-animate">

                <div class="bd-label">
                    Travel Your Way
                </div>

                <h2>
                    Enjoy The Freedom
                    Of The <span>Open Road.</span>
                </h2>

                <p>
                    For travellers who prefer independent
                    road journeys, Beyond Drive+ also introduces
                    self-drive rental options through partnerships
                    with private vehicle owners.
                </p>

                <div class="bd-rental-points">

                    <div class="bd-rental-point">
                        <span>✓</span>
                        <div>
                            Explore available self-drive
                            rental options.
                        </div>
                    </div>

                    <div class="bd-rental-point">
                        <span>✓</span>
                        <div>
                            Review vehicle availability
                            and rental requirements.
                        </div>
                    </div>

                    <div class="bd-rental-point">
                        <span>✓</span>
                        <div>
                            Understand driver eligibility
                            and applicable rental terms.
                        </div>
                    </div>

                    <div class="bd-rental-point">
                        <span>✓</span>
                        <div>
                            Complete the applicable rental
                            agreement before your journey.
                        </div>
                    </div>

                </div>

                <a href="{{ url('/contact') }}"
                   class="bd-btn bd-btn-primary">

                    Enquire About Rentals →

                </a>

            </div>


            <div class="bd-rental-image bd-animate">

                <img
                    src="{{ asset('images/self-drive.jpg') }}"
                    alt="Self drive road trip experience"
                    loading="lazy"
                    onerror="this.style.display='none';"
                >

            </div>

        </div>

    </section>


    <!-- =========================
         12. CUSTOMER SUPPORT
    ========================== -->

    <section class="bd-support">

        <div class="bd-support-inner">

            <div class="bd-support-content bd-animate">

                <div class="bd-label">
                    We Are Here To Help
                </div>

                <h2>
                    Let's Plan Your
                    <span>Next Journey.</span>
                </h2>

                <p>
                    Need help discovering a destination?
                    Want to know more about a tour package?
                    Have questions about your travel plans?
                </p>

                <p>
                    Get in touch with Beyond Drive+ and
                    let us help you explore your options.
                </p>

                <a href="{{ url('/contact') }}"
                   class="bd-btn bd-btn-primary">

                    Contact Our Team →

                </a>

            </div>


            <div class="bd-support-card bd-animate">

                <div class="bd-support-item">

                    <div class="bd-support-icon">☎</div>

                    <div>
                        <small>Call Our Travel Support</small>

                        <a href="tel:+917205804011">
                            +91-7205804011
                        </a>
                    </div>

                </div>


                <div class="bd-support-item">

                    <div class="bd-support-icon">✉</div>

                    <div>
                        <small>Email Us</small>

                        <a href="mailto:support@beyonddriveplus.com">
                            support@beyonddriveplus.com
                        </a>
                    </div>

                </div>


                <div class="bd-support-item">

                    <div class="bd-support-icon">📍</div>

                    <div>
                        <small>Our Travel Region</small>

                        <strong>Odisha, India</strong>
                    </div>

                </div>


                <div class="bd-support-item">

                    <div class="bd-support-icon">💬</div>

                    <div>
                        <small>WhatsApp Assistance</small>

                        <a href="https://wa.me/917205804011"
                           target="_blank"
                           rel="noopener">

                            Chat With Us

                        </a>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         13. FREQUENTLY ASKED QUESTIONS
    ========================== -->

    <section class="bd-faq">

        <div class="bd-faq-inner">

            <div class="bd-faq-header bd-animate">

                <div class="bd-label">
                    Need More Information?
                </div>

                <h2>
                    Frequently Asked
                    <span>Questions.</span>
                </h2>

            </div>


            <div class="bd-faq-list">

                <details class="bd-faq-item bd-animate">

                    <summary>
                        What is Beyond Drive+?
                    </summary>

                    <div class="bd-faq-answer">
                        Beyond Drive+ is a travel platform
                        focused on helping travellers discover
                        destinations across Odisha, explore tour
                        packages and find different travel experiences.
                    </div>

                </details>


                <details class="bd-faq-item bd-animate">

                    <summary>
                        Which destinations can I explore?
                    </summary>

                    <div class="bd-faq-answer">
                        You can explore destinations across
                        Odisha's 30 districts, including temples,
                        beaches, waterfalls, hill stations,
                        wildlife sanctuaries, lakes, heritage
                        locations and more.
                    </div>

                </details>


                <details class="bd-faq-item bd-animate">

                    <summary>
                        How can I book a tour package?
                    </summary>

                    <div class="bd-faq-answer">
                        Visit our Packages page, browse the
                        available tour experiences and select
                        a package to view its details and
                        booking information.
                    </div>

                </details>


                <details class="bd-faq-item bd-animate">

                    <summary>
                        Do you provide family and weekend trips?
                    </summary>

                    <div class="bd-faq-answer">
                        Our package listings include different
                        travel experiences such as family trips,
                        weekend getaways, spiritual journeys
                        and adventure experiences. Availability
                        and package details are shown with
                        the respective listings.
                    </div>

                </details>


                <details class="bd-faq-item bd-animate">

                    <summary>
                        Can I enquire about self-drive rentals?
                    </summary>

                    <div class="bd-faq-answer">
                        Yes. You can contact our team to enquire
                        about self-drive rental options. Rentals
                        are facilitated through private vehicle
                        owner partnerships and are subject to
                        vehicle availability, driver eligibility
                        and applicable rental terms.
                    </div>

                </details>


                <details class="bd-faq-item bd-animate">

                    <summary>
                        How can I contact Beyond Drive+?
                    </summary>

                    <div class="bd-faq-answer">
                        You can contact us by phone at
                        +91-7205804011, email us at
                        support@beyonddriveplus.com or use
                        the Contact Us page on our website.
                    </div>

                </details>


                <details class="bd-faq-item bd-animate">

                    <summary>
                        Are package prices and inclusions fixed?
                    </summary>

                    <div class="bd-faq-answer">
                        Package prices, inclusions, exclusions,
                        travel dates and other details are
                        specified in the relevant package
                        listing and booking confirmation.
                        Please review those details before booking.
                    </div>

                </details>

            </div>

        </div>

    </section>


    <!-- =========================
         14. IMPORTANT INFORMATION
    ========================== -->

    <section class="bd-information">

        <div class="bd-information-inner bd-animate">

            <h3>A Note About Our Services</h3>

            <p>
                Destination information, package descriptions,
                estimated prices, inclusions, exclusions,
                availability and timings are subject to the
                details published on the website and the
                applicable booking confirmation. Package
                availability and terms may change. Please
                review the relevant information before
                completing a booking. Self-drive rentals are
                facilitated through partnerships with private
                vehicle owners and are subject to vehicle
                availability, driver eligibility, applicable
                rental conditions and the rental agreement.
                For complete information, please read our
                <a href="{{ url('/terms') }}"
                   style="color:#d9610c;font-weight:800;">
                    Terms & Conditions
                </a>.
            </p>

        </div>

    </section>


    <!-- =========================
         15. FINAL CTA
    ========================== -->

    <section class="bd-cta">

        <div class="bd-cta-inner bd-animate">

            <div class="bd-label"
                 style="color:white;justify-content:center;">

                Your Next Adventure Starts Here

            </div>

            <h2>
                Ready To Go Beyond?
            </h2>

            <p>
                Discover beautiful destinations, explore
                exciting tour packages and start planning
                your next memorable journey with Beyond Drive+.
            </p>

            <div class="bd-cta-buttons">

                <a href="{{ url('/packages') }}"
                   class="bd-btn">

                    Explore Packages →

                </a>

                <a href="{{ url('/contact') }}"
                   class="bd-btn">

                    Plan Your Trip

                </a>

            </div>

        </div>

    </section>

</div>


<!-- =========================
     SCROLL REVEAL ANIMATION
========================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const elements = document.querySelectorAll('.bd-animate');

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        elements.forEach(function(element) {
            element.classList.add('bd-show');
        });
        return;
    }

    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver(function(entries) {

            entries.forEach(function(entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add('bd-show');

                    observer.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.10,
            rootMargin: '0px 0px -30px 0px'
        });

        elements.forEach(function(element) {
            observer.observe(element);
        });

    } else {

        elements.forEach(function(element) {
            element.classList.add('bd-show');
        });

    }

});
</script>

@endsection
