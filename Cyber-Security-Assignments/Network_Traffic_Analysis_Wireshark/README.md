# Network Traffic Analysis with Wireshark

Cyber Security Assignment 02 — Network Traffic Analysis with Wireshark.

**Author:** M. N. Fatheen (0037)
**Tool used:** Wireshark 4.6.9 (TShark)

## About

This project analyzes real network packet captures (pcaps) using Wireshark. It covers TCP connection setup and teardown, DNS lookups and reverse DNS, HTTP requests and responses, and optional anomaly cases such as TCP on port 53, a TELNET session, an HTTP image request, and cleartext command shells.

## Folder layout

```
Network_Traffic_Analysis_Wireshark/
├── README.md
├── M.N.Fatheen_0037_CyberSecurityAssignment_02_NetworkTrafficAnalysis.pdf   # final corrected report
├── Cyber_Security_Assignment_02_Network_Traffic_Analysis_Wireshark.pdf       # assignment brief
├── pcaps/
│   ├── tcp-ecn-sample.pcap
│   ├── dns-icmp.pcapng
│   ├── dns-icmp.pcapng.gz
│   ├── dns-remoteshell.pcap
│   └── http.cap
└── screenshots/                  # 8 genuine Wireshark screenshots
    ├── wireshark_tcp_loaded.png
    ├── wireshark_tcp_filter.png
    ├── wireshark_dns_filter.png
    ├── wireshark_http_filter.png
    ├── wireshark_dns_anomaly.png
    ├── wireshark_tcp_fin.png
    ├── wireshark_telnet.png
    └── wireshark_http_emptygif.png
```

## Key findings

- **TCP (tcp-ecn-sample.pcap):** connection between 1.1.23.3 and 1.1.12.1 on ports 46557 → 80; handshake in frames 1–3; FIN at frames 474 and 478; 479 packets total.
- **DNS (dns-icmp.pcapng):** www.wireshark.org resolves to 174.137.42.65; reverse DNS returns google-public-dns-a/b.google.com and b.resolvers.Level3.net.
- **HTTP (http.cap):** frame 4 GET /download.html, frame 38 returns 200 OK (text/html); frames 18 and 27 show ad requests (text/html).
- **Optional anomalies:** TCP on port 53 (frames 14–38) between 192.168.1.3 and 192.168.1.2; TELNET session at frames 83, 87, 89, 93, 97, 99, 103, 105; HTTP image request GET /images/empty.gif to www.goals365.com (304); cleartext command shells on ports 53, 23, and 80 (frames 109–131).

## How to view

Open the PDF report with any PDF reader. Open the `.pcap`/`.pcapng` files in Wireshark to reproduce the analysis. Screenshots are stored in `screenshots/`.