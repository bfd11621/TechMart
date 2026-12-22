<template>
  <PublicLayout>
    <!-- Header Banner -->
    <div class="bg-[#042562] text-white py-16 border-b border-navy-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-blue-300 uppercase tracking-wider mb-3">
          <router-link to="/" class="hover:text-white">Home</router-link>
          <span>/</span>
          <span class="text-white">Enterprise Services & Solutions</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black">Turnkey IT Engineering & Infrastructure Services</h1>
        <p class="text-sm sm:text-base text-blue-200 mt-2 max-w-2xl leading-relaxed">
          From greenfield datacenter rack fit-outs to enterprise networking, cybersecurity, cloud, smart spaces, and custom software, our engineering teams deliver end-to-end IT integration.
        </p>
      </div>
    </div>

    <!-- Main Solutions Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Solution 1: Data Center & Power Infrastructure -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-card-hover transition-all space-y-4 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-[#042562] flex items-center justify-center">
              <Layers class="w-7 h-7" />
            </div>
            <h3 class="text-lg font-black text-[#042562]">Data Center & Power Infrastructure</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
              Turnkey design, power, cooling, and physical protection for mission-critical, Tier-compliant data centers.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-700 pt-2 border-t border-slate-100">
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Data Center Design & Consultancy</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Modular Data Center Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>UPS & Power Infrastructure</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Cooling & Environmental Control Systems</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Rack & Containment Systems</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Fire Detection & Suppression Systems</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Data Center Monitoring & DCIM Systems</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Structured Cabling & Network Infrastructure</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Physical Security & Access Control Systems</span>
              </li>
            </ul>
          </div>
          <router-link
            to="/catalog?category=data-center-infrastructure"
            class="text-xs font-bold text-[#1865C0] hover:text-[#042562] flex items-center gap-1 pt-4 border-t border-slate-100"
          >
            <span>Explore Data Center Solutions</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </router-link>
        </div>

        <!-- Solution 2: Enterprise Networking -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-card-hover transition-all space-y-4 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-[#042562] flex items-center justify-center">
              <Network class="w-7 h-7" />
            </div>
            <h3 class="text-lg font-black text-[#042562]">Enterprise Networking</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
              High-availability campus, branch, and backbone connectivity built for performance, scalability, and uptime.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-700 pt-2 border-t border-slate-100">
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>LAN/WAN Network Design & Implementation</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Core, Distribution & Access Switching Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Wireless LAN & Wi-Fi Infrastructure</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Structured Cabling & Fiber Backbone Infrastructure</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>SD-WAN & Branch Connectivity Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Network Monitoring & Performance Optimization</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Network Testing, Documentation & Maintenance Support</span>
              </li>
            </ul>
          </div>
          <router-link
            to="/catalog?category=networking-equipment"
            class="text-xs font-bold text-[#1865C0] hover:text-[#042562] flex items-center gap-1 pt-4 border-t border-slate-100"
          >
            <span>Browse Networking Hardware</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </router-link>
        </div>

        <!-- Solution 3: Cybersecurity Solutions -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-card-hover transition-all space-y-4 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-[#042562] flex items-center justify-center">
              <ShieldCheck class="w-7 h-7" />
            </div>
            <h3 class="text-lg font-black text-[#042562]">Cybersecurity Solutions</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
              End-to-end threat prevention, visibility, and incident response to safeguard enterprise networks and data.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-700 pt-2 border-t border-slate-100">
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Firewall & Perimeter Security Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Endpoint Protection & Antivirus Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Email & Web Security Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Security Information & Event Management (SIEM)</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Identity & Access Management (IAM)</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Vulnerability Assessment & Penetration Testing (VAPT)</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Data Protection, Backup & Disaster Recovery Security</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Security Monitoring, Incident Response & Support</span>
              </li>
            </ul>
          </div>
          <router-link
            to="/contact"
            class="text-xs font-bold text-[#1865C0] hover:text-[#042562] flex items-center gap-1 pt-4 border-t border-slate-100"
          >
            <span>Request Security Consultation</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </router-link>
        </div>

        <!-- Solution 4: MDC & Cloud Solutions -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-card-hover transition-all space-y-4 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-[#042562] flex items-center justify-center">
              <Cloud class="w-7 h-7" />
            </div>
            <h3 class="text-lg font-black text-[#042562]">MDC & Cloud Solutions</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
              Resilient compute, storage, virtualization, and hybrid cloud architectures with continuous system support.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-700 pt-2 border-t border-slate-100">
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Server Infrastructure Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Storage & Backup Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Virtualization Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Cloud Infrastructure & Migration Services</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Microsoft & Linux System Administration</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Data Backup, Recovery & Business Continuity</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>VDI, Thin Client & Centralized Computing Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>System Monitoring, Maintenance & Technical Support</span>
              </li>
            </ul>
          </div>
          <router-link
            to="/catalog?category=servers-and-workstations"
            class="text-xs font-bold text-[#1865C0] hover:text-[#042562] flex items-center gap-1 pt-4 border-t border-slate-100"
          >
            <span>Browse Server & Cloud Hardware</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </router-link>
        </div>

        <!-- Solution 5: Smart City & Infrastructure Services -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-card-hover transition-all space-y-4 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-[#042562] flex items-center justify-center">
              <Building2 class="w-7 h-7" />
            </div>
            <h3 class="text-lg font-black text-[#042562]">Smart City & Infrastructure Services</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
              Intelligent spaces, audio-visual collaboration, public safety, and preventive IT maintenance services.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-700 pt-2 border-t border-slate-100">
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Smart Meeting Room & Smart Classroom Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Smart Building Management Systems (BMS)</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Audio-Visual & Video Conferencing Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Interactive Display & Collaboration Systems</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Smart Surveillance & Public Safety Infrastructure</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>IT Infrastructure Support & Preventive Maintenance</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Network, Server, Storage & System Admin Support</span>
              </li>
            </ul>
          </div>
          <router-link
            to="/contact"
            class="text-xs font-bold text-[#1865C0] hover:text-[#042562] flex items-center gap-1 pt-4 border-t border-slate-100"
          >
            <span>Explore Smart Solutions</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </router-link>
        </div>

        <!-- Solution 6: Software Solutions -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-card-hover transition-all space-y-4 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-[#042562] flex items-center justify-center">
              <Code2 class="w-7 h-7" />
            </div>
            <h3 class="text-lg font-black text-[#042562]">Software Solutions</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
              Custom-built applications, seamless integrations, and data-driven automation tailored to your operations.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-700 pt-2 border-t border-slate-100">
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Custom Web & Mobile Application Development</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Enterprise Software Development</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>UI/UX Design & Front-End Development</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>API Integration & System Integration</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Database Design & Management Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Business Intelligence & Automation Solutions</span>
              </li>
              <li class="flex items-start gap-2">
                <Check class="w-3.5 h-3.5 text-[#16A34A] shrink-0 mt-0.5" />
                <span>Software Maintenance, Support & Enhancement</span>
              </li>
            </ul>
          </div>
          <router-link
            to="/contact"
            class="text-xs font-bold text-[#1865C0] hover:text-[#042562] flex items-center gap-1 pt-4 border-t border-slate-100"
          >
            <span>Discuss a Software Project</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </router-link>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>

<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
import {
  Layers,
  Network,
  ShieldCheck,
  Cloud,
  Building2,
  Code2,
  Check,
  ArrowRight,
} from 'lucide-vue-next';
</script>