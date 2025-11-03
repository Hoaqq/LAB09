@props(['type' => 'button', 'variant' => 'primary'])

<style>
    .btn {
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.2s;
        cursor: pointer;
        outline: none;
        margin: 2px;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }
    .btn-primary {
        background: linear-gradient(90deg, #64f09aff 0%, #eb83caff 100%);
        color: #fff;
    }
    .btn-primary:hover {
        background: linear-gradient(90deg, #64f09aff 0%, #eb83caff 100%);
        box-shadow: 0 4px 16px rgba(0,123,255,0.15);
        transform: translateY(-2px) scale(1.04);
    }
    .btn-danger {
        background: linear-gradient(90deg, #dc3545 0%, #a71d2a 100%);
        color: #fff;
    }
    .btn-danger:hover {
        background: linear-gradient(90deg, #a71d2a 0%, #dc3545 100%);
        box-shadow: 0 4px 16px rgba(220,53,69,0.15);
        transform: translateY(-2px) scale(1.04);
    }
    .btn-success {
        background: linear-gradient(90deg, #28a745 0%, #218838 100%);
        color: #fff;
    }
    .btn-success:hover {
        background: linear-gradient(90deg, #218838 0%, #28a745 100%);
        box-shadow: 0 4px 16px rgba(40,167,69,0.15);
        transform: translateY(-2px) scale(1.04);
    }
    .btn-warning {
        background: linear-gradient(90deg, #ffc107 0%, #e0a800 100%);
        color: #212529;
    }
    .btn-warning:hover {
        background: linear-gradient(90deg, #e0a800 0%, #ffc107 100%);
        box-shadow: 0 4px 16px rgba(255,193,7,0.15);
        transform: translateY(-2px) scale(1.04);
    }
    .btn-info {
        background: linear-gradient(90deg, #17a2b8 0%, #117a8b 100%);
        color: #fff;
    }
    .btn-info:hover {
        background: linear-gradient(90deg, #117a8b 0%, #17a2b8 100%);
        box-shadow: 0 4px 16px rgba(23,162,184,0.15);
        transform: translateY(-2px) scale(1.04);
    }
    .btn-secondary {
        background: linear-gradient(90deg, #6c757d 0%, #343a40 100%);
        color: #fff;
    }
    .btn-secondary:hover {
        background: linear-gradient(90deg, #343a40 0%, #6c757d 100%);
        box-shadow: 0 4px 16px rgba(108,117,125,0.15);
        transform: translateY(-2px) scale(1.04);
    }
    .btn-rainbow {
        background: linear-gradient(90deg, #ff0080, #7928ca, #007bff, #00ffb8, #ffcd1e);
        color: #fff;
        box-shadow: 0 2px 12px rgba(255,0,128,0.12);
        border: 2px solid #fff3;
    }
    .btn-rainbow:hover {
        background: linear-gradient(270deg, #ffcd1e, #00ffb8, #007bff, #7928ca, #ff0080);
        box-shadow: 0 6px 24px rgba(255,0,128,0.18);
        transform: scale(1.07) rotate(-2deg);
    }
</style>
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn btn-' . $variant]) }}>
    {{ $slot }}
</button>
