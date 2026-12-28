        /* CTC Simple Monochrome 80mm Thermal Receipt Styles */
        .thermal-paper {
            background: #ffffff;
            color: #000000;
            width: 100%;
            max-width: 80mm;
            margin: 0 auto;
            padding: 14px 13px 16px;
            border-radius: 6px;
            border: 1px solid #d4d4d8;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            font-size: 11.5px;
            line-height: 1.4;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
            position: relative;
        }

        .thermal-header {
            text-align: center;
            padding-bottom: 6px;
        }

        .thermal-crest-row {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .thermal-crest-tag {
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #000000;
            border-top: 1px solid #000000;
            border-bottom: 1px solid #000000;
            padding: 2.5px 4px;
            text-align: center;
            white-space: nowrap;
        }

        .thermal-crest-svg {
            width: 60px;
            height: 60px;
            display: block;
            flex-shrink: 0;
        }

        .thermal-shop {
            font-size: 15.5px;
            font-weight: 900;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #000000;
            line-height: 1.18;
            margin-bottom: 2px;
        }

        .thermal-tagline {
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #27272a;
            margin-bottom: 3px;
        }

        .thermal-address {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            color: #000000;
            line-height: 1.35;
        }

        .thermal-tel {
            font-size: 10px;
            font-weight: 700;
            color: #000000;
            line-height: 1.4;
            margin-top: 1px;
        }

        .thermal-rule-solid {
            border-top: 1.5px solid #000000;
            margin: 6px 0;
        }

        .thermal-rule-dashed {
            border-top: 1px dashed #000000;
            margin: 6px 0;
        }

        .thermal-meta-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 2px 8px;
            font-size: 10px;
            line-height: 1.35;
            color: #000000;
        }

        .thermal-meta-right {
            text-align: right;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-variant-numeric: tabular-nums;
        }

        .thermal-meta-strong {
            font-weight: 800;
        }

        .thermal-customer-line {
            margin-top: 3px;
            font-size: 10px;
            font-weight: 600;
            color: #000000;
        }

        .thermal-table-head {
            background: #ffffff;
            border-top: 1.5px solid #000000;
            border-bottom: 1.5px solid #000000;
            padding: 4px 2px;
            margin: 6px 0 4px;
        }

        .thermal-col-label {
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #000000;
            margin-bottom: 1px;
        }

        .thermal-grid-4 {
            display: grid;
            grid-template-columns: 20px 0.65fr 1fr 1.15fr;
            gap: 4px;
            align-items: baseline;
            text-align: right;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10.5px;
            font-variant-numeric: tabular-nums;
        }

        .thermal-grid-4 > :first-child {
            text-align: left;
        }

        .thermal-table-head .thermal-grid-4 {
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .thermal-item {
            padding: 3.5px 2px;
        }

        .thermal-item + .thermal-item {
            border-top: 1px dotted #71717a;
        }

        .thermal-item-name {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.01em;
            color: #000000;
            word-break: break-word;
            margin-bottom: 1px;
        }

        .thermal-item-total {
            font-weight: 800;
        }

        .thermal-item-retail-strike {
            text-decoration: line-through;
            opacity: 0.78;
        }

        .thermal-summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9.5px;
            font-weight: 600;
            color: #27272a;
            padding: 1px 2px 4px;
            margin-bottom: 2px;
        }

        .thermal-totals-list {
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 0 2px;
            font-size: 10.5px;
            font-variant-numeric: tabular-nums;
        }

        .thermal-total-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
            color: #000000;
            font-weight: 500;
        }

        .thermal-total-val {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 600;
            color: #000000;
            text-align: right;
        }

        .thermal-net-box {
            margin: 5px 0;
            padding: 5px 2px;
            border-top: 1px solid #000000;
            border-bottom: 1.5px solid #000000;
            background: #ffffff;
            color: #000000;
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.03em;
        }

        .thermal-net-box .thermal-total-val {
            color: #000000;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 0.01em;
        }

        .thermal-payment-box {
            margin-top: 2px;
            padding: 2px 2px 3px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 2.5px;
            font-size: 10.5px;
            font-variant-numeric: tabular-nums;
        }

        .thermal-savings-box {
            margin-top: 6px;
            padding: 5px 6px;
            border: 1.5px dashed #000000;
            border-radius: 3px;
            text-align: center;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #000000;
            background: #ffffff;
        }

        .thermal-void-stamp {
            margin: 6px 0;
            padding: 4px;
            border: 2px solid #000000;
            color: #000000;
            text-align: center;
            font-weight: 900;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .thermal-footer {
            text-align: center;
            margin-top: 7px;
            padding-top: 7px;
            border-top: 1px dashed #000000;
            color: #000000;
        }

        .thermal-footer-thanks {
            font-size: 10.5px;
            font-weight: 900;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .thermal-footer-sub {
            font-size: 9px;
            font-weight: 600;
            color: #27272a;
            margin-top: 2px;
        }

        .thermal-footer-note {
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #27272a;
            margin-top: 2px;
        }

        /* Pure monochrome black & white crest */
        .ctc-crest-bg { fill: #ffffff; }
        .ctc-crest-outer { stroke: #000000; }
        .ctc-crest-inner { stroke: #000000; }
        .ctc-crest-dot { fill: #000000; }
        .ctc-crest-script { fill: #000000; }
        .ctc-crest-sub { fill: #000000; }
        .ctc-flag-border { stroke: #000000; }
        .ctc-flag-green { fill: #000000; }
        .ctc-flag-white { fill: #ffffff; }
        .ctc-flag-red { fill: url(#ctc-print-hatch); }

        @media print {
            .thermal-paper {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                width: 72mm !important;
                max-width: 72mm !important;
                padding: 1.5mm 2mm 4mm !important;
                margin: 0 auto !important;
                font-size: 10.5px !important;
                line-height: 1.35 !important;
                color: #000000 !important;
                background: #ffffff !important;
            }

            .thermal-paper * {
                color: #000000 !important;
            }

            .thermal-item + .thermal-item {
                border-top-color: #000000 !important;
            }
        }
